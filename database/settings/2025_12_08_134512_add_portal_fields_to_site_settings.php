<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Exceptions\SettingAlreadyExists;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $defaults = [
            'portal_name' => 'BDUHub',
            'portal_description' => 'BDUHub connects students, faculty, and staff at Bahir Dar University.',
            'portal_og_image' => '',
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
