<?php

declare(strict_types=1);

use App\Http\Controllers\McpOAuthRegisterController;
use App\Http\Middleware\ResetFeatureAccessState;
use App\Mcp\Servers\BDUHubServer;
use Illuminate\Support\Facades\Route;
use Laravel\Mcp\Facades\Mcp;

Mcp::oauthRoutes(registration: false);

Route::post('/oauth/register', McpOAuthRegisterController::class)
    ->middleware('throttle:mcp-registration')
    ->name('mcp.oauth.register');

// Keep existing OAuth clients on the same protected endpoint during upgrades.
foreach (['/mcp/bduhub', '/mcp/koakademy'] as $endpoint) {
    Mcp::web($endpoint, BDUHubServer::class)
        ->middleware([
            ResetFeatureAccessState::class,
            'auth.mcp',
            App\Http\Middleware\EnsureUserAccountAccess::class,
            'api.enabled',
            'mcp.enabled',
            'api.tenant',
            'throttle:mcp',
        ]);
}
