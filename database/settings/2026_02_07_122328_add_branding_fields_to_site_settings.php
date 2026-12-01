<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Exceptions\SettingAlreadyExists;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $defaults = [
            'app_name' => 'BDUHub',
            'app_short_name' => 'BDUHub',
            'organization_name' => 'Bahir Dar University',
            'organization_short_name' => 'BDU',
            'organization_address' => 'Bahir Dar, Ethiopia',
            'support_email' => '',
            'support_phone' => '',
            'tagline' => 'University services for students, faculty, and staff',
            'copyright_text' => '',
            'theme_color' => '#164B80',
            'currency' => 'ETB',
        ];

        foreach ($defaults as $key => $value) {
            try {
                $this->migrator->add("site.{$key}", $value);
            } catch (SettingAlreadyExists) {
                // Already present from schema dump or earlier run
            }
        }
    }
};
