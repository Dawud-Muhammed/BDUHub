<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SchoolLevel;
use App\Models\Department;
use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class SchoolDepartmentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $school = School::query()->firstOrCreate(['code' => 'BDU'], [
                'name' => 'Bahir Dar University',
                'school_level' => SchoolLevel::HigherEducation,
                'country_code' => 'ET',
                'description' => 'ባሕር ዳር ዩኒቨርሲቲ · Bahir Dar University',
                'location' => 'Bahir Dar, Ethiopia',
                'email' => 'registrar@bduhub.test',
                'is_active' => true,
            ]);

            $units = [
                ['Faculty of Computing', 'Poly Campus', [
                    'CS' => 'Computer Science', 'IT' => 'Information Technology',
                    'IS' => 'Information Systems', 'SE' => 'Software Engineering',
                ]],
                ['College of Business and Economics', 'Bahir Dar', [
                    'MGT' => 'Management', 'MKT' => 'Marketing Management',
                    'FIN' => 'Accounting and Finance', 'HR' => 'Human Resource Management',
                    'HM' => 'Hotel Management', 'TM' => 'Tourism Management', 'CA' => 'Culinary Arts',
                ]],
                ['College of Education and Behavioral Sciences', 'Bahir Dar', ['GE' => 'General Education']],
                ['College of Science', 'Peda Campus', [
                    'MATH' => 'Mathematics', 'PHYS' => 'Physics', 'CHEM' => 'Chemistry', 'BIO' => 'Biology',
                ]],
                ['College of Medicine and Health Sciences', 'Tibebe Ghion Campus', [
                    'NURS' => 'Nursing', 'PHARM' => 'Pharmacy', 'MED' => 'Medicine',
                ]],
                ['School of Law', 'Gish Abay Campus', ['LAW' => 'Law']],
            ];

            foreach ($units as [$college, $campus, $departments]) {
                foreach ($departments as $code => $name) {
                    Department::query()->firstOrCreate([
                        'school_id' => $school->id,
                        'code' => $code,
                    ], [
                        'name' => $name,
                        'description' => $college.' · Bahir Dar University',
                        'email' => mb_strtolower($code).'@bduhub.test',
                        'location' => $campus,
                        'is_active' => true,
                        'metadata' => ['college' => $college],
                    ]);
                }
            }
        });
    }
}
