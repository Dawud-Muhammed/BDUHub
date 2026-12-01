<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Http\Middleware\EnsureUserAccountAccess;
use App\Http\Middleware\ResetFeatureAccessState;
use App\Http\Middleware\SetApiTenantContext;
use App\Http\Middleware\SetTenantContext;
use App\Settings\SiteSettings;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets\AccountWidget;
use HoceineEl\UndoToast\UndoToastPlugin;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Rupadana\ApiService\ApiServicePlugin;

final class PortalPanelProvider extends PanelProvider
{
    private readonly SiteSettings $settings;

    public function __construct($app)
    {
        parent::__construct($app);

        $this->settings = app(SiteSettings::class);
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('portal')
            ->path('portal')
            ->authGuard('portal')
            ->login()
            ->passwordReset()
            ->brandName(fn (): string => $this->settings->getPortalName())
            ->brandLogo(fn (): ?string => $this->settings->logo ? $this->settings->getLogo() : asset('images/bduhub-wordmark.svg'))
            ->brandLogoHeight('3rem')
            ->favicon(fn (): string => $this->settings->getFavicon())
            ->colors([
                'primary' => '#164B80',
            ])
            ->discoverResources(in: app_path('Filament/Portal/Resources'), for: 'App\Filament\Portal\Resources')
            ->discoverPages(in: app_path('Filament/Portal/Pages'), for: 'App\Filament\Portal\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Portal/Widgets'), for: 'App\Filament\Portal\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->plugins([
                ApiServicePlugin::make()
                    ->middleware([SetApiTenantContext::class]),
                UndoToastPlugin::make(),
            ])
            ->middleware([
                ResetFeatureAccessState::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetTenantContext::class,
                \App\Http\Middleware\SecurityHeaders::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureUserAccountAccess::class,
            ]);
    }
}
