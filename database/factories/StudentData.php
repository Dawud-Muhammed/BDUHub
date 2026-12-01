<?php

declare(strict_types=1);

namespace Database\Factories;

/** Fictitious personal data for local student records. */
final class StudentData
{
    public const array MALE_NAMES = [
        'Abel', 'Abiy', 'Amanuel', 'Bereket', 'Dawit', 'Elias', 'Fikru', 'Getachew',
        'Habtamu', 'Kebede', 'Melaku', 'Mesfin', 'Samuel', 'Solomon', 'Tesfaye', 'Yonas',
    ];

    public const array FEMALE_NAMES = [
        'Almaz', 'Aster', 'Bethlehem', 'Biruktawit', 'Desta', 'Eden', 'Elsabet', 'Hana',
        'Hiwot', 'Kalkidan', 'Liya', 'Mekdes', 'Meron', 'Rahel', 'Selam', 'Tigist',
    ];

    /** @return array{city: string, region: string} */
    public static function randomOrigin(): array
    {
        $origins = [
            ['city' => 'Bahir Dar', 'region' => 'Amhara'],
            ['city' => 'Gondar', 'region' => 'Amhara'],
            ['city' => 'Dessie', 'region' => 'Amhara'],
            ['city' => 'Adama', 'region' => 'Oromia'],
            ['city' => 'Hawassa', 'region' => 'Sidama'],
            ['city' => 'Addis Ababa', 'region' => 'Addis Ababa'],
        ];

        return $origins[array_rand($origins)];
    }

    public static function randomAddress(): string
    {
        return 'Kebele '.fake()->numerify('##').', Bahir Dar, Ethiopia';
    }

    public static function randomLrn(): string
    {
        return fake()->numerify('############');
    }

    public static function randomPhoneNumber(): string
    {
        return '+2519'.fake()->numerify('########');
    }

    public static function randomBirthDate(int $minAge = 16, int $maxAge = 25): string
    {
        return fake()->dateTimeBetween("-{$maxAge} years", "-{$minAge} years")->format('Y-m-d');
    }

    public static function calculateAge(string $birthDate): int
    {
        return (int) now()->diff(\Carbon\Carbon::parse($birthDate))->y;
    }

    public static function emergencyContact(): string
    {
        $names = [...self::MALE_NAMES, ...self::FEMALE_NAMES];
        $name = $names[array_rand($names)];
        $parent = self::MALE_NAMES[array_rand(self::MALE_NAMES)];

        return "Guardian: {$name} {$parent} - ".self::randomPhoneNumber();
    }

    /** @return array{mobile: string, whatsapp: string} */
    public static function randomContacts(): array
    {
        return ['mobile' => self::randomPhoneNumber(), 'whatsapp' => self::randomPhoneNumber()];
    }
}
