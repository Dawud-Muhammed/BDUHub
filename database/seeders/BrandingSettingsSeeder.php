<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class BrandingSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'app_name' => 'BDUHub',
            'app_short_name' => 'BDUHub',
            'organization_name' => 'Bahir Dar University',
            'organization_short_name' => 'BDU',
            'organization_address' => 'Bahir Dar, Ethiopia',
            'tagline' => 'University services for students, faculty, and staff',
            'theme_color' => '#164B80',
            'currency' => 'ETB',
            'auth_layout' => 'split',
            'default_country_code' => '+251',
        ];

        foreach ($defaults as $name => $value) {
            DB::table('settings')->insertOrIgnore([
                'group' => 'site',
                'name' => $name,
                'locked' => false,
                'payload' => json_encode($value, JSON_THROW_ON_ERROR),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
