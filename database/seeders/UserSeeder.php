<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

final class UserSeeder extends Seeder
{
    private ?int $schoolId;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->schoolId = School::query()->where('code', 'BDU')->first(['id'])?->id;

        // Create System Developer account
        $this->createUserWithRole(
            'System Developer',
            'developer@bduhub.test',
            UserRole::Developer
        );

        // Create System Administrators
        $this->createUserWithRole(
            'System Administrator',
            'admin@bduhub.test',
            UserRole::Admin
        );

        $this->createUserWithRole(
            'IT Administrator',
            'it.admin@bduhub.test',
            UserRole::Admin
        );

        // Create University Leadership
        $this->createUserWithRole(
            'Dr. Almaz Tesfaye',
            'president@bduhub.test',
            UserRole::President
        );

        $this->createUserWithRole(
            'Dr. Elias Abebe',
            'vp.academic@bduhub.test',
            UserRole::VicePresident
        );

        // Create Academic Administration
        $this->createUserWithRole(
            'Dr. Hana Kebede',
            'dean.engineering@bduhub.test',
            UserRole::Dean
        );

        $this->createUserWithRole(
            'Dr. Yonas Assefa',
            'dean.business@bduhub.test',
            UserRole::Dean
        );

        $this->createUserWithRole(
            'Prof. Tigist Ayele',
            'associate.dean@bduhub.test',
            UserRole::AssociateDean
        );

        // Create Department Heads
        $this->createUserWithRole(
            'Prof. Samuel Mengistu',
            'it.head@bduhub.test',
            UserRole::DepartmentHead
        );

        $this->createUserWithRole(
            'Prof. Meron Tadesse',
            'ba.head@bduhub.test',
            UserRole::DepartmentHead
        );

        $this->createUserWithRole(
            'Prof. Bereket Alemu',
            'hm.head@bduhub.test',
            UserRole::DepartmentHead
        );

        // Create Program Chairs
        $this->createUserWithRole(
            'Prof. Rahel Getachew',
            'cs.chair@bduhub.test',
            UserRole::ProgramChair
        );

        $this->createUserWithRole(
            'Prof. Dawit Yimer',
            'it.chair@bduhub.test',
            UserRole::ProgramChair
        );

        // Create Faculty Members
        $this->createUserWithRole(
            'Dr. Hiwot Gebre',
            'h.gebre@bduhub.test',
            UserRole::Professor,
            [
                'faculty_id_number' => 'FAC-DEMO-001',
            ]
        );

        $this->createUserWithRole(
            'Dr. Amanuel Belay',
            'a.belay@bduhub.test',
            UserRole::AssociateProfessor
        );

        $this->createUserWithRole(
            'Prof. Selam Teshome',
            's.teshome@bduhub.test',
            UserRole::AssistantProfessor
        );

        $this->createUserWithRole(
            'Mr. Yonatan Wale',
            'y.wale@bduhub.test',
            UserRole::Instructor
        );

        $this->createUserWithRole(
            'Ms. Eden Haile',
            'e.haile@bduhub.test',
            UserRole::PartTimeFaculty
        );

        // Create Student Services Staff
        $this->createUserWithRole(
            'Ms. Mekdes Getu',
            'registrar@bduhub.test',
            UserRole::Registrar
        );

        $this->createUserWithRole(
            'Ms. Biruktawit Adane',
            'asst.registrar@bduhub.test',
            UserRole::AssistantRegistrar
        );

        $this->createUserWithRole(
            'Ms. Hana Worku',
            'student.affairs@bduhub.test',
            UserRole::StudentAffairsOfficer
        );

        $this->createUserWithRole(
            'Ms. Liya Alemayehu',
            'guidance@bduhub.test',
            UserRole::GuidanceCounselor
        );

        $this->createUserWithRole(
            'Mr. Melaku Tadesse',
            'librarian@bduhub.test',
            UserRole::Librarian
        );

        // Create Finance & Administration Staff
        $this->createUserWithRole(
            'Ms. Kalkidan Seifu',
            'cashier@bduhub.test',
            UserRole::Cashier
        );

        $this->createUserWithRole(
            'Mr. Dawit Nigussie',
            'accounting@bduhub.test',
            UserRole::AccountingOfficer
        );

        $this->createUserWithRole(
            'Ms. Desta Asrat',
            'bursar@bduhub.test',
            UserRole::BursarOfficer
        );

        $this->createUserWithRole(
            'Ms. Aster Getahun',
            'hr.manager@bduhub.test',
            UserRole::HRManager
        );

        // Create Support Staff
        $this->createUserWithRole(
            'Mr. Habtamu Girma',
            'it.support@bduhub.test',
            UserRole::ITSupport
        );

        $this->createUserWithRole(
            'Mr. Abel Kebede',
            'security1@bduhub.test',
            UserRole::SecurityGuard
        );

        $this->createUserWithRole(
            'Mr. Mesfin Getu',
            'maintenance1@bduhub.test',
            UserRole::MaintenanceStaff
        );

        $this->createUserWithRole(
            'Ms. Tigist Tesema',
            'admin.assistant1@bduhub.test',
            UserRole::AdministrativeAssistant
        );

        $this->createUserWithRole(
            'Ms. Elsabet Kassa',
            'admin.assistant2@bduhub.test',
            UserRole::AdministrativeAssistant
        );

        // Create Sample Students
        $this->createUserWithRole(
            'Dawit Amanuel Tesfaye',
            'dawit.tesfaye@student.bduhub.test',
            UserRole::Student
        );

        $this->createUserWithRole(
            'Eden Fikru',
            'eden.fikru@student.bduhub.test',
            UserRole::Student
        );

        $this->createUserWithRole(
            'Solomon Haile',
            'solomon.haile@student.bduhub.test',
            UserRole::GraduateStudent
        );

        // Keep legacy users for backward compatibility
        $this->createUserWithRole(
            'Legacy User 1',
            'legacy1@bduhub.test',
            UserRole::User
        );

        $this->createUserWithRole(
            'Legacy User 2',
            'legacy2@bduhub.test',
            UserRole::User
        );

        $this->command->info('University users seeded successfully!');
        $this->command->info('Total users created: '.User::count());
        $this->command->line('');
        $this->command->info('Sample login credentials:');
        $this->command->line('Developer: developer@bduhub.test / password');
        $this->command->line('Admin: admin@bduhub.test / password');
        $this->command->line('President: president@bduhub.test / password');
        $this->command->line('Registrar: registrar@bduhub.test / password');
        $this->command->line('Cashier: cashier@bduhub.test / password');
        $this->command->line('Student: dawit.tesfaye@student.bduhub.test / password');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUserWithRole(string $name, string $email, UserRole $role, array $attributes = []): User
    {
        $user = User::query()->create(array_merge([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => $role,
            'email_verified_at' => now(),
            'school_id' => $this->schoolId,
        ], $attributes));

        if ($this->schoolId !== null) {
            $user->addToOrganization($this->schoolId, ['is_primary' => true, 'role' => $role->value]);
        }

        $spatieRole = Role::findByName($role->value, 'web');
        $user->assignRole($spatieRole);

        return $user;
    }
}
