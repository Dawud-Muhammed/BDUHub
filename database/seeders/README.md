# Database Seeders

The seeders in this directory populate BDUHub with fictitious students, employees, academic programs, fees and dates for local development. The university and campus names identify the setting. The sample schedules and curricula are illustrative.

## What Gets Seeded

- system users and staff roles
- courses, subjects, rooms, and faculty
- students and linked accounts
- classes, schedules, and enrollments
- tuition, payments, and related transactions
- clearance and related administrative records

The demo creates one university with departments across its campuses. You can rerun the full seed command on this database. If a database already contains institutional records, run `php artisan migrate` to upgrade it. The demo uses fixed sample IDs and belongs in a separate, empty database. Individual seeders have dependencies and some create new records on each invocation. The senior-high-school curriculum examples remain available separately.

## Run the Seeders

On an empty local database, run

```bash
php artisan migrate --seed
```

On a migrated database with empty application tables, run

```bash
php artisan db:seed
```

To run a specific seeder, use

```bash
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=StudentSeeder
```

## Default Accounts

The local demo accounts share the password shown below.

- `developer@bduhub.test` / `password`
- `admin@bduhub.test` / `password`
- `h.gebre@bduhub.test` / `password`
- `president@bduhub.test` / `password`
- `registrar@bduhub.test` / `password`
- `cashier@bduhub.test` / `password`
- `dawit.tesfaye@student.bduhub.test` / `password`

Additional staff, faculty, and student accounts are also seeded. The latest list is in [UserSeeder.php](./UserSeeder.php), [FacultySeeder.php](./FacultySeeder.php), and [StudentSeeder.php](./StudentSeeder.php).

## Email Patterns

- staff and faculty accounts use `@bduhub.test`
- student accounts use `@student.bduhub.test`

## Typical Use Cases

- demo data for UI work
- integration tests that need realistic relations
- local verification of enrollment, billing, and clearance flows

## Notes

- Do not depend on seeded record counts in feature code.
- Prefer factories for tests unless you explicitly need the seeded graph.
- If you change seeded credentials or identities, update this document in the same change.
