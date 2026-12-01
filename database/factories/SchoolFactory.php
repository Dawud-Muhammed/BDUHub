<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\SchoolLevel;
use App\Models\School;
use Illuminate\Database\Eloquent\Factories\Factory;
use Override;

/**
 * @extends Factory<School>
 */
final class SchoolFactory extends Factory
{
    #[Override]
    protected $model = School::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $uniqueId = $this->faker->unique()->numberBetween(1000, 9999);

        $schoolNames = [
            'Bahir Dar University', 'Faculty of Computing', 'College of Science',
            'College of Business and Economics', 'College of Medicine and Health Sciences',
        ];
        $schoolCodes = ['BDU', 'FC', 'COS', 'CBE', 'CMHS'];

        $selectedIndex = $this->faker->numberBetween(0, count($schoolNames) - 1);
        $name = $schoolNames[$selectedIndex].' '.$uniqueId;
        $code = $schoolCodes[$selectedIndex].$uniqueId;

        return [
            'name' => $name,
            'code' => $code,
            'school_level' => SchoolLevel::HigherEducation,
            'description' => $this->faker->paragraph(3),
            'dean_name' => $this->faker->name(),
            'dean_email' => $this->faker->safeEmail(),
            'location' => $this->faker->randomElement([
                'Poly Campus', 'Peda Campus', 'Tibebe Ghion Campus', 'Gish Abay Campus',
            ]),
            'phone' => $this->faker->phoneNumber(),
            'email' => mb_strtolower($code).'@bduhub.test',
            'is_active' => true,
            'metadata' => [
                'established_year' => $this->faker->numberBetween(1980, 2020),
                'accreditation_status' => $this->faker->randomElement(['Accredited', 'Candidate', 'Pending']),
                'student_capacity' => $this->faker->numberBetween(500, 3000),
            ],
        ];
    }

    /**
     * Indicate that the school is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the school is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    /**
     * Create a school with specific name and code.
     */
    public function withNameAndCode(string $name, string $code): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => $name,
            'code' => mb_strtoupper($code),
            'email' => mb_strtolower($code).'@bduhub.test',
        ]);
    }
}
