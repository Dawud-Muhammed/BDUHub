<?php

declare(strict_types=1);

use App\Services\SettingsShareService;
use App\Settings\SiteSettings;
use Illuminate\Http\Request;

it('uses bduhub defaults when site branding settings are empty', function (): void {
    $settings = app(SiteSettings::class);
    $settings->name = null;
    $settings->app_name = null;
    $settings->app_short_name = null;
    $settings->organization_name = null;
    $settings->organization_short_name = null;

    expect($settings->getAppName())->toBe('BDUHub')
        ->and($settings->getAppShortName())->toBe('BDUHub')
        ->and($settings->getOrganizationName())->toBe('Bahir Dar University')
        ->and($settings->getOrganizationShortName())->toBe('BDU');
});

it('shares normalized branding values for frontend consumers', function (): void {
    $settings = app(SiteSettings::class);
    $settings->app_name = 'Campus Suite';
    $settings->app_short_name = 'CS';
    $settings->organization_name = 'Campus Suite University';
    $settings->organization_short_name = 'CSU';
    $settings->tagline = 'Built for modern campuses';
    $settings->theme_color = '#225588';
    $settings->currency = 'USD';
    $settings->logo = '/storage/branding/logo.png';
    $settings->favicon = '/storage/branding/favicon.png';

    $branding = app(SettingsShareService::class)->getBranding();

    expect($branding)
        ->toMatchArray([
            'appName' => 'Campus Suite',
            'appShortName' => 'CS',
            'organizationName' => 'Campus Suite University',
            'organizationShortName' => 'CSU',
            'tagline' => 'Built for modern campuses',
            'themeColor' => '#225588',
            'currency' => 'USD',
            'logo' => '/storage/branding/logo.png',
            'favicon' => '/storage/branding/favicon.png',
        ]);
});

it('detects the configured portal host and ignores legacy portal names on that domain', function (): void {
    config(['app.portal_host' => 'localhost']);

    $settings = app(SiteSettings::class);
    $settings->app_name = 'BDUHub';
    $settings->portal_name = 'BDUHub';

    $service = app(SettingsShareService::class);
    $portalRequest = Request::create('https://localhost/login');
    $adminRequest = Request::create('https://127.0.0.1/login');

    expect($service->isPortalDomain($portalRequest))->toBeTrue()
        ->and($service->getAppName($portalRequest))->toBe('BDUHub')
        ->and($service->isPortalDomain($adminRequest))->toBeFalse()
        ->and($service->getAppName($adminRequest))->toBe('BDUHub');
});

it('keeps a custom portal name on the portal domain', function (): void {
    config(['app.portal_host' => 'localhost']);

    $settings = app(SiteSettings::class);
    $settings->app_name = 'BDUHub';
    $settings->portal_name = 'BDUHub Faculty Portal';

    $service = app(SettingsShareService::class);
    $portalRequest = Request::create('https://localhost/login');

    expect($service->getAppName($portalRequest))->toBe('BDUHub Faculty Portal');
});

it('resolves relative branding asset paths to storage URLs and preserves absolute URLs', function (): void {
    $defaultDisk = config('filesystems.default');
    config(["filesystems.disks.{$defaultDisk}.url" => 'https://storage.bduhub.test']);

    $settings = app(SiteSettings::class);
    $settings->logo = 'branding/logo.png';
    $settings->favicon = 'https://cdn.example.com/favicon.png';

    expect($settings->getLogo())->toBe('https://storage.bduhub.test/branding/logo.png')
        ->and($settings->getFavicon())->toBe('https://cdn.example.com/favicon.png');
});
