<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DocumentLocation;
use App\Models\StudentContact;
use App\Models\StudentEducationInfo;
use App\Models\StudentParentsInfo;
use App\Models\StudentsPersonalInfo;
use Illuminate\Database\Seeder;

final class StudentRelatedTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Document Locations
        $documentLocations = [
            [
                'picture_1x1' => 'documents/students/1/1x1.jpg',
                'picture_2x2' => 'documents/students/1/2x2.jpg',
                'birth_certificate' => 'documents/students/1/birth_cert.pdf',
                'transcript_records' => 'documents/students/1/transcript.pdf',
                'good_moral' => 'documents/students/1/good_moral.pdf',
            ],
            [
                'picture_1x1' => 'documents/students/2/1x1.jpg',
                'picture_2x2' => 'documents/students/2/2x2.jpg',
                'birth_certificate' => 'documents/students/2/birth_cert.pdf',
                'transcript_records' => 'documents/students/2/transcript.pdf',
                'good_moral' => 'documents/students/2/good_moral.pdf',
            ],
            [
                'picture_1x1' => 'documents/students/3/1x1.jpg',
                'picture_2x2' => 'documents/students/3/2x2.jpg',
                'birth_certificate' => 'documents/students/3/birth_cert.pdf',
                'transcript_records' => 'documents/students/3/transcript.pdf',
                'good_moral' => 'documents/students/3/good_moral.pdf',
            ],
        ];

        foreach ($documentLocations as $documentLocation) {
            DocumentLocation::query()->create($documentLocation);
        }

        // Student Contacts
        $studentContacts = [
            [
                'personal_contact' => '+251917123456',
                'facebook' => 'dawit.tesfaye.student',
                'emergency_contact_name' => 'Almaz Assefa',
                'emergency_contact_phone' => '+251918123456',
                'emergency_contact_relationship' => 'Mother',
            ],
            [
                'personal_contact' => '+251918123456',
                'facebook' => 'selam.fikru.student',
                'emergency_contact_name' => 'Fikru Getachew',
                'emergency_contact_phone' => '+251919123456',
                'emergency_contact_relationship' => 'Father',
            ],
            [
                'personal_contact' => '+251919123456',
                'facebook' => 'yonas.belay.student',
                'emergency_contact_name' => 'Meron Alemu',
                'emergency_contact_phone' => '+251920123456',
                'emergency_contact_relationship' => 'Mother',
            ],
        ];

        foreach ($studentContacts as $studentContact) {
            StudentContact::query()->create($studentContact);
        }

        // Students Personal Info
        $personalInfos = [
            [
                'place_of_birth' => 'Bahir Dar, Ethiopia',
                'citizenship' => 'Ethiopian',
                'blood_type' => 'O+',
                'height' => 170.50,
                'weight' => 65.00,
                'father_occupation' => 'Engineer',
                'mother_occupation' => 'Teacher',
                'hobbies' => 'Reading, Gaming, Programming',
                'special_skills' => 'Web Development, Graphic Design',
            ],
            [
                'place_of_birth' => 'Gondar, Ethiopia',
                'citizenship' => 'Ethiopian',
                'blood_type' => 'A+',
                'height' => 155.00,
                'weight' => 50.00,
                'father_occupation' => 'Businessman',
                'mother_occupation' => 'Nurse',
                'hobbies' => 'Dancing, Singing, Cooking',
                'special_skills' => 'Event Planning, Public Speaking',
            ],
            [
                'place_of_birth' => 'Dessie, Ethiopia',
                'citizenship' => 'Ethiopian',
                'blood_type' => 'B+',
                'height' => 175.00,
                'weight' => 70.00,
                'father_occupation' => 'Doctor',
                'mother_occupation' => 'Lawyer',
                'hobbies' => 'Basketball, Music, Photography',
                'special_skills' => 'Leadership, Problem Solving',
            ],
        ];

        foreach ($personalInfos as $personalInfo) {
            StudentsPersonalInfo::query()->create($personalInfo);
        }

        // Student Parents Info
        $parentsInfos = [
            [
                'father_name' => 'Tesfaye Amanuel',
                'father_occupation' => 'Civil Engineer',
                'father_contact' => '+251916123456',
                'father_email' => 'tesfaye.amanuel@example.test',
                'mother_name' => 'Almaz Assefa',
                'mother_occupation' => 'Elementary Teacher',
                'mother_contact' => '+251918123456',
                'mother_email' => 'almaz.assefa@example.test',
                'family_address' => 'Kebele 01, Bahir Dar, Amhara',
            ],
            [
                'father_name' => 'Fikru Getachew',
                'father_occupation' => 'Business Owner',
                'father_contact' => '+251917123456',
                'father_email' => 'fikru.getachew@example.test',
                'mother_name' => 'Hiwot Adane',
                'mother_occupation' => 'Registered Nurse',
                'mother_contact' => '+251919123456',
                'mother_email' => 'hiwot.adane@example.test',
                'family_address' => 'Kebele 04, Gondar, Amhara',
            ],
            [
                'father_name' => 'Belay Adane',
                'father_occupation' => 'Medical Doctor',
                'father_contact' => '+251918123456',
                'father_email' => 'belay.adane@example.test',
                'mother_name' => 'Meron Alemu',
                'mother_occupation' => 'Lawyer',
                'mother_contact' => '+251920123456',
                'mother_email' => 'meron.alemu@example.test',
                'family_address' => 'Kebele 06, Dessie, Amhara',
            ],
        ];

        foreach ($parentsInfos as $parentInfo) {
            StudentParentsInfo::query()->create($parentInfo);
        }

        // Student Education Info
        $educationInfos = [
            [
                'elementary_school' => 'Sample Elementary School',
                'elementary_year_graduated' => '2015',
                'high_school' => 'Sample High School',
                'high_school_year_graduated' => '2019',
                'senior_high_school' => 'Bahir Dar Secondary School',
                'senior_high_year_graduated' => '2021',
            ],
            [
                'elementary_school' => 'Example Elementary School',
                'elementary_year_graduated' => '2014',
                'high_school' => 'Example Science High School',
                'high_school_year_graduated' => '2018',
                'senior_high_school' => 'Bahir Dar Secondary School',
                'senior_high_year_graduated' => '2020',
            ],
            [
                'elementary_school' => 'Demo Elementary School',
                'elementary_year_graduated' => '2016',
                'high_school' => 'Demo Catholic High School',
                'high_school_year_graduated' => '2020',
                'senior_high_school' => 'Bahir Dar Secondary School',
                'senior_high_year_graduated' => '2022',
            ],
        ];

        foreach ($educationInfos as $educationInfo) {
            StudentEducationInfo::query()->create($educationInfo);
        }

        $this->command->info('Student related tables seeded successfully!');
    }
}
