<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

final class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $school = School::query()->first();
        $schoolId = $school?->id ?? 1;

        $faculties = [
            // Information Technology Faculty
            [
                'faculty_id_number' => 'FAC-IT-001',
                'first_name' => 'Abel',
                'last_name' => 'Abebe',
                'middle_name' => 'Kebede',
                'email' => 'abel.abebe@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251917123456',
                'department' => 'Information Technology',
                'office_hours' => 'Monday-Friday 8:00AM-5:00PM',
                'birth_date' => '1980-05-15',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Experienced IT professional with 15+ years in software development.',
                'education' => 'PhD in Computer Science, Master in Information Technology',
                'courses_taught' => 'Programming, Database Systems, Software Engineering',
                'status' => 'active',
                'gender' => 'Male',
                'age' => 44,
            ],
            [
                'faculty_id_number' => 'FAC-IT-004',
                'first_name' => 'Aster',
                'last_name' => 'Kifle',
                'middle_name' => 'Desta',
                'email' => 'aster.kifle@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251921123456',
                'department' => 'Information Technology',
                'office_hours' => 'Monday-Friday 9:00AM-6:00PM',
                'birth_date' => '1975-03-20',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Senior professor with expertise in computer science and artificial intelligence.',
                'education' => 'PhD in Computer Science, Master in Software Engineering',
                'courses_taught' => 'Advanced Algorithms, Machine Learning, Artificial Intelligence',
                'status' => 'active',
                'gender' => 'Female',
                'age' => 49,
            ],
            [
                'faculty_id_number' => 'FAC-IT-002',
                'first_name' => 'Rahel',
                'last_name' => 'Tessema',
                'middle_name' => 'Belay',
                'email' => 'rahel.tessema@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251918123456',
                'department' => 'Information Technology',
                'office_hours' => 'Monday-Friday 9:00AM-6:00PM',
                'birth_date' => '1985-08-20',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Network security specialist and web development expert.',
                'education' => 'Master in Computer Science, Bachelor in Information Technology',
                'courses_taught' => 'Network Security, Web Development, System Administration',
                'status' => 'active',
                'gender' => 'Female',
                'age' => 39,
            ],
            [
                'faculty_id_number' => 'FAC-IT-003',
                'first_name' => 'Samuel',
                'last_name' => 'Getu',
                'middle_name' => 'Kebede',
                'email' => 'samuel.getu@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251919123456',
                'department' => 'Information Technology',
                'office_hours' => 'Tuesday-Saturday 10:00AM-7:00PM',
                'birth_date' => '1982-03-10',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Mobile app developer and UI/UX design specialist.',
                'education' => 'Master in Information Systems, Bachelor in Computer Science',
                'courses_taught' => 'Mobile Development, UI/UX Design, Human Computer Interaction',
                'status' => 'active',
                'gender' => 'Male',
                'age' => 42,
            ],
            [
                'faculty_id_number' => 'FAC-DEMO-001',
                'first_name' => 'Hiwot',
                'last_name' => 'Gebre',
                'middle_name' => 'Hailu',
                'email' => 'h.gebre@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251917123000',
                'department' => 'Information Technology',
                'office_hours' => 'Monday-Friday 8:00AM-5:00PM',
                'birth_date' => '1981-02-14',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Demo faculty account used for previewing faculty workflows.',
                'education' => 'PhD in Computer Science, Master in Information Technology',
                'courses_taught' => 'Software Engineering, Programming Fundamentals',
                'status' => 'active',
                'gender' => 'Female',
                'age' => 44,
            ],

            // Business Administration Faculty
            [
                'faculty_id_number' => 'FAC-BA-001',
                'first_name' => 'Mekdes',
                'last_name' => 'Assefa',
                'middle_name' => 'Haile',
                'email' => 'mekdes.assefa@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251920123457',
                'department' => 'Management',
                'office_hours' => 'Monday-Friday 8:30AM-5:30PM',
                'birth_date' => '1978-11-25',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Business strategy consultant with extensive corporate experience.',
                'education' => 'MBA in Strategic Management, Bachelor in Business Administration',
                'courses_taught' => 'Strategic Management, Business Planning, Entrepreneurship',
                'status' => 'active',
                'gender' => 'Female',
                'age' => 46,
            ],
            [
                'faculty_id_number' => 'FAC-BA-002',
                'first_name' => 'Yonas',
                'last_name' => 'Sisay',
                'middle_name' => 'Legesse',
                'email' => 'yonas.sisay@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251921123457',
                'department' => 'Management',
                'office_hours' => 'Monday-Friday 9:00AM-6:00PM',
                'birth_date' => '1983-07-12',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Financial analyst and accounting expert.',
                'education' => 'CPA, Master in Business Administration, Bachelor in Accounting',
                'courses_taught' => 'Financial Management, Accounting, Business Mathematics',
                'status' => 'active',
                'gender' => 'Male',
                'age' => 41,
            ],

            // Hotel Management Faculty
            [
                'faculty_id_number' => 'FAC-HM-001',
                'first_name' => 'Selam',
                'last_name' => 'Alemu',
                'middle_name' => 'Asrat',
                'email' => 'selam.alemu@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251922123457',
                'department' => 'Hotel Management',
                'office_hours' => 'Monday-Friday 8:00AM-5:00PM',
                'birth_date' => '1981-09-18',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Former hotel operations manager with international experience.',
                'education' => 'Master in Hotel Management, Bachelor in Tourism',
                'courses_taught' => 'Hotel Operations, Front Office Management, Hospitality Marketing',
                'status' => 'active',
                'gender' => 'Female',
                'age' => 43,
            ],
            [
                'faculty_id_number' => 'FAC-HM-002',
                'first_name' => 'Dawit',
                'last_name' => 'Girma',
                'middle_name' => 'Gashaw',
                'email' => 'dawit.girma@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251923123457',
                'department' => 'Hotel Management',
                'office_hours' => 'Tuesday-Saturday 10:00AM-7:00PM',
                'birth_date' => '1979-12-05',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Executive chef with culinary arts expertise.',
                'education' => 'Culinary Arts Degree, Bachelor in Hotel Management',
                'courses_taught' => 'Culinary Arts, Food Service Management, Kitchen Operations',
                'status' => 'active',
                'gender' => 'Male',
                'age' => 45,
            ],

            // Additional Faculty for variety
            [
                'faculty_id_number' => 'FAC-GEN-001',
                'first_name' => 'Meron',
                'last_name' => 'Abera',
                'middle_name' => 'Dejene',
                'email' => 'meron.abera@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251924123457',
                'department' => 'General Education',
                'office_hours' => 'Monday-Friday 7:00AM-4:00PM',
                'birth_date' => '1984-04-30',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'Mathematics and Statistics professor.',
                'education' => 'Master in Mathematics, Bachelor in Mathematics Education',
                'courses_taught' => 'Mathematics, Statistics, Research Methods',
                'status' => 'active',
                'gender' => 'Female',
                'age' => 40,
            ],
            [
                'faculty_id_number' => 'FAC-GEN-002',
                'first_name' => 'Melaku',
                'last_name' => 'Haile',
                'middle_name' => 'Beyene',
                'email' => 'melaku.haile@bduhub.test',
                'password' => Hash::make('password'),
                'phone_number' => '+251925123457',
                'department' => 'General Education',
                'office_hours' => 'Monday-Friday 8:00AM-5:00PM',
                'birth_date' => '1977-01-22',
                'address_line1' => 'Bahir Dar, Ethiopia',
                'biography' => 'English and Communication professor.',
                'education' => 'Master in English Literature, Bachelor in English Education',
                'courses_taught' => 'English, Communication Skills, Technical Writing',
                'status' => 'active',
                'gender' => 'Male',
                'age' => 47,
            ],
        ];

        foreach ($faculties as $faculty) {
            Faculty::query()->create(array_merge($faculty, [
                'id' => Str::uuid(),
                'school_id' => $schoolId,
            ]));
        }

        $this->command->info('Faculty seeded successfully!');
    }
}
