<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\GeneralSetting;
use Illuminate\Database\Seeder;

final class GeneralSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (GeneralSetting::query()->doesntExist()) {
            $today = now();
            $startYear = $today->month < 9 ? $today->year - 1 : $today->year;
            $endYear = $startYear + 1;

            GeneralSetting::factory()->create([
                'semester' => 1,
                'curriculum_year' => "{$startYear} - {$endYear}",
                'school_starting_date' => "{$startYear}-09-15",
                'school_ending_date' => "{$endYear}-07-15",
            ]);
        }
    }
}
