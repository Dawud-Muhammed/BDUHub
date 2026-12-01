<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\LaravelSettings\Support\SettingsCacheFactory;

return new class extends Migration
{
    public function up(): void
    {
        // Existing balances retain their currency. This default applies to future settings.
        Schema::table('general_settings', function (Blueprint $table): void {
            $table->string('currency')->default('ETB')->change();
        });

        DB::transaction(function (): void {
            $this->updateSiteSettings();
            $this->updateGeneralSettings();
        });

        $cache = app(SettingsCacheFactory::class)->build('database');
        if ($cache->isEnabled()) {
            DB::afterCommit(fn () => $cache->clear());
        }
    }

    public function down(): void
    {
        // Restoring text would overwrite installations that selected these names themselves.
        Schema::table('general_settings', function (Blueprint $table): void {
            $table->string('currency')->default('PHP')->change();
        });
    }

    private function updateSiteSettings(): void
    {
        $siteDefaults = [
            'name' => ['Filament & Inertia Starter Kit', 'BDUHub'],
            'description' => ['The skeleton application for the Laravel framework with RILT stack and Filament v4 as Admin Panel.', 'Bahir Dar University management platform'],
            'app_name' => ['KoAkademy', 'BDUHub'],
            'app_short_name' => ['KOA', 'BDUHub'],
            'organization_name' => ['KoAkademy', 'Bahir Dar University'],
            'organization_short_name' => ['KOA', 'BDU'],
            'portal_name' => ['KoAkademy', 'BDUHub'],
            'portal_description' => ['KoAkademy portal - manage your classes, students, and schedules', 'BDUHub connects students, faculty, and staff at Bahir Dar University.'],
            'tagline' => ['Your Campus, Your Connection', 'University services for students, faculty, and staff'],
        ];

        DB::table('settings')->where('group', 'site')->where('locked', false)
            ->whereIn('name', array_keys($siteDefaults))
            ->lockForUpdate()->get(['id', 'name', 'payload'])
            ->each(function (object $row) use ($siteDefaults): void {
                if (! is_string($row->name) || ! isset($siteDefaults[$row->name]) || ! is_string($row->payload)) {
                    return;
                }

                [$old, $new] = $siteDefaults[$row->name];

                if (json_decode($row->payload, true) === $old) {
                    DB::table('settings')->where('id', $row->id)->update([
                        'payload' => json_encode($new, JSON_THROW_ON_ERROR),
                    ]);
                }
            });
    }

    private function updateGeneralSettings(): void
    {
        $generalDefaults = [
            'site_name' => ['KoAkademy', 'BDUHub'],
            'site_description' => ['KoAkademy Administrative System', 'Bahir Dar University management platform'],
            'seo_title' => ['KoAkademy', 'BDUHub'],
            'seo_keywords' => ['education, college, sample campus, example city', 'Bahir Dar University, student services, enrollment'],
            'email_from_name' => ['KoAkademy', 'BDUHub'],
            'email_from_address' => ['noreply@koakademy.edu', null],
            'support_email' => ['support@koakademy.edu', null],
            'support_phone' => ['+63 49 834 3251', null],
            'school_portal_url' => ['https://portal.koakademy.edu', null],
            'school_portal_title' => ['KoAkademy Portal', 'BDUHub Portal'],
            'school_portal_description' => ['Student portal for KoAkademy', 'Student portal for Bahir Dar University'],
        ];

        foreach ($generalDefaults as $column => [$old, $new]) {
            DB::table('general_settings')->where($column, $old)->update([$column => $new]);
        }

        $jsonDefaults = [
            'seo_metadata' => [
                'description' => ['KoAkademy Administrative System', 'Bahir Dar University management platform'],
                'author' => ['KoAkademy IT Department', 'Bahir Dar University'],
            ],
            'social_network' => [
                'facebook' => ['https://facebook.com/koakademy.edu', null],
            ],
        ];

        DB::table('general_settings')->select('id', 'seo_metadata', 'social_network')->lockForUpdate()->eachById(
            function (object $row) use ($jsonDefaults): void {
                foreach ($jsonDefaults as $column => $fields) {
                    $payload = $row->{$column};
                    if (! is_string($payload)) {
                        continue;
                    }
                    $old = json_decode($payload, true);
                    if (! is_array($old)) {
                        continue;
                    }

                    $updated = $old;
                    foreach ($fields as $field => [$legacy, $replacement]) {
                        if (($old[$field] ?? null) === $legacy) {
                            $updated[$field] = $replacement;
                        }
                    }

                    if ($updated !== $old) {
                        DB::table('general_settings')->where('id', $row->id)->update([
                            $column => json_encode($updated, JSON_THROW_ON_ERROR),
                        ]);
                    }
                }
            }
        );
    }
};
