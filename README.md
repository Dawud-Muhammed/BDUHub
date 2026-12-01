<p align="center"><img src="public/images/bduhub-mark.svg" alt="BDUHub" width="88" height="88"></p>

# BDUHub

BDUHub is a self-hosted management platform for Bahir Dar University. The registrar, colleges, and departments can manage enrollment, course offerings, schedules, student records, tuition, and reporting. Faculty and students have dedicated portals for their academic work.

## Run locally

Use PHP 8.5.12 or later in the 8.5 series, Composer 2, SQLite, and Node.js 26.13.0. On Arch Linux and Omarchy, check that the CLI loads `iconv`, `sockets`, `intl`, `sodium`, `gd`, `exif`, and `pdo_sqlite`. The development guide includes the package names and PHP configuration steps. [Development guide](docs/src/content/docs/start-here/development.mdx)

```bash
git clone https://github.com/Dawud-Muhammed/BDUHub.git
cd BDUHub
mise install
composer setup
composer dev
```

`composer setup` installs dependencies, initializes the local environment and SQLite database, generates keys and route helpers, and builds the frontend. `composer dev` starts the server, queue listener, log watcher, and Vite. The local defaults use database-backed sessions, queue, and cache, and write mail to the application log.

For a fresh local demo, run `php artisan migrate --seed` after `composer setup`. Open the [portal login](http://127.0.0.1:8000/login) or [Filament administration](http://127.0.0.1:8000/admin) and use `admin@bduhub.test` with password `password`. For a fresh institution with your own administrator, visit [local setup](http://127.0.0.1:8000/setup) before loading sample data. [Seed data guide](database/seeders/README.md)

For later sessions, run `composer dev` from the project directory and leave the terminal open while using the site. Press Ctrl+C to stop the development processes.

## Features

| Area | Workflows |
| --- | --- |
| Admissions | Versioned enrollment blueprints, eligibility checks, approvals, and staged publication |
| Academics | Degree programs, class schedules, attendance, faculty workloads, grading, and reporting |
| Student and faculty portals | Academic progress, timetables, digital IDs, and gradebooks |
| Finance | Tuition assessment, payments, receipts, and statements |
| Campus services | Library circulation, inventory, announcements, notifications, and student medical records |
| Administration | Institutional settings, role-based access, authentication, and optional integrations |

The application uses Laravel 13, Filament 5, Inertia 3, and React 19. The core and its optional Composer modules share an authorization model and database. [Architecture](docs/src/content/docs/start-here/architecture.mdx) · [Enrollment guides](docs/src/content/docs/enrollment-policies/overview.mdx) · [Public API](docs/src/content/docs/api/api-overview.mdx)

## Verify a checkout

```bash
php artisan test
npm run build
npm run docs:check
```

## Deployment and institutional review

Use synthetic records for evaluation. Earlier audits identified concerns around access control, data exposure, financial records, and migrations. Review those findings, confirm the university’s grading and admissions policies, and test backup recovery before storing institutional data. The built-in Philippine CHED report provider serves deployments with that curriculum. BDU-specific regulatory exports require an approved specification. [Upstream audit](https://github.com/yukazakiri/koakademy/issues/440) · [Reporting providers](docs/src/content/docs/development/regulatory-report-providers.mdx)

The production guides cover Docker Swarm, Compose, PostgreSQL, Redis, and Gotenberg. Published-release instructions require a BDUHub image and matching installer assets in the chosen registry and GitHub repository. [Installation](docs/src/content/docs/self-hosting/installation.mdx) · [Deployment and backups](docs/src/content/docs/self-hosting/deployment.mdx)

Contributors can use the development and testing workflow in the contribution guide. Report vulnerabilities privately through the security process. BDUHub is licensed under the GNU AGPL-3.0-or-later. [Contributing](CONTRIBUTING.md) · [Security policy](SECURITY.md) · [License](LICENSE.md)
