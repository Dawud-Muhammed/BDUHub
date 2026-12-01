<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            // All demo rows and their marker commit together, including on a retry.
            $created = DB::table('settings')->insertOrIgnore([
                'group' => 'demo',
                'name' => 'university_sample_data',
                'locked' => false,
                'payload' => 'true',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($created === 0) {
                $this->command?->info('The BDUHub sample data has already been seeded.');

                return;
            }

            // The sample enrollments reference fixed IDs and must never attach to existing records.
            foreach (['schools', 'users', 'students', 'faculty', 'courses', 'rooms'] as $table) {
                if (DB::table($table)->exists()) {
                    throw new RuntimeException('The BDUHub demo requires an empty application database. Existing records were preserved.');
                }
            }

            $this->call([
                BrandingSettingsSeeder::class,
                GeneralSettingSeeder::class,
                SchoolDepartmentSeeder::class,
                RolesSeeder::class,
                UserSeeder::class,
                CourseSeeder::class,
                RoomSeeder::class,
                FacultySeeder::class,
                SubjectSeeder::class,
                StudentRelatedTablesSeeder::class,
                StudentSeeder::class,
                AccountSeeder::class,
                ClassSeeder::class,
                ScheduleSeeder::class,
                StudentEnrollmentSeeder::class,
                StudentEnrollmentCurrentSemesterSeeder::class,
                SubjectEnrollmentSeeder::class,
                ClassEnrollmentSeeder::class,
                StudentTuitionSeeder::class,
                TransactionSeeder::class,
                StudentClearanceSeeder::class,
            ]);
        });
    }
}
