# Global Consultancy Education

**[gconsultancy.co.uk](https://www.gconsultancy.co.uk)** — Study abroad consultancy CRM and public website built with Laravel 12.

![Sign-in page](docs/screenshots/login-desktop.png)

## What is this?

One Laravel application that replaces WordPress and Excel for Global Consultancy Education:

- **Public website.** Marketing pages with destinations, services, a course finder, a contact form and WhatsApp.
- **CRM.** Admin and consultant workspace for leads, students, documents, applications, universities and courses.
- **Student portal.** Students sign in to see their own record and application progress.

## Screenshots

| Dashboard | Students |
| --- | --- |
| ![CRM dashboard](docs/screenshots/crm-dashboard.png) | ![Student list with home and international filter](docs/screenshots/crm-students.png) |

| Add a student (home or international) | Document fields |
| --- | --- |
| ![Add student form with student type](docs/screenshots/crm-student-form.png) | ![Admin document fields](docs/screenshots/crm-document-fields.png) |

| Course catalogue | Partner universities |
| --- | --- |
| ![Course catalogue with filters](docs/screenshots/crm-course-catalogue.png) | ![Partner universities](docs/screenshots/crm-universities.png) |

| Public website | On a phone |
| --- | --- |
| ![Public home page](docs/screenshots/public-home.png) | ![Sign-in on a phone](docs/screenshots/login-phone.png) ![Dashboard on a phone](docs/screenshots/crm-dashboard-phone.png) |

Screenshots are taken from a local development database with demo data only.

## Features

**Access and security**
- Sign-in with lockout, TOTP two-factor and forced password change.
- Three roles (admin, consultant, student) and 38 permissions. Consultants see only the students assigned to them.
- Audit log of every change.

**Students**
- Student records with Excel import and export, duplicate detection and a profile-completeness score.
- Home or international student type, with the fields for each (UK postcode, settlement status and share code, or passport and country of residence), and a list filter by type.
- Staff can add extra labelled fields to any student, and attach any file up to 20 MB. Script and executable files are refused, and files are stored privately.

**Documents**
- An admin screen for document fields: who each field applies to, accepted file types, size limit, required, and expiry.
- Every upload is renamed on the server to `{student ID}_{field}_v{version}_{date-time}.{ext}`, for example `GC-2026-0001_passport_v1_20261022-211500.pdf`.
- Versions are kept, files are checked by their real content, and downloads are logged.

**Leads, applications and catalogue**
- Lead pipeline with assignment and one-click conversion to a student.
- Applications with status history, notes and tasks.
- Universities, courses, study levels, subjects and intakes, with filters by country, level and intake, and a list of application deadlines in the next 60 days.

**Design**
- Serif design system: Playfair Display headings, Source Sans 3 body text, ivory background and a gold accent.
- Split-layout sign-in page, and layouts tested at phone and desktop widths.

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Laravel 12, MySQL 8 |
| Frontend | Blade, Tailwind CSS 3.4, Alpine.js 3 |
| Build | Vite (built assets are committed for Hostinger) |
| Auth | Laravel Breeze, TOTP 2FA, role-based permissions |
| Hosting | Hostinger shared hosting (no Redis, Docker or Node on the server) |

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

The seeder creates an admin account and prints the password once.

To try each role locally, create one test account per role (refuses to run in production):

```bash
php artisan db:seed --class=DemoAccountsSeeder
```

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@gconsultancy.co.uk | Admin@12345 |
| Consultant | consultant@gconsultancy.co.uk | Consultant@12345 |
| Student | student@gconsultancy.co.uk | Student@12345 |

These passwords are public, so they exist only on your own machine.

## Testing

```bash
php artisan test          # 266 tests
./vendor/bin/pint         # Code formatting
```

## Deploy to Hostinger

Requires PHP 8.3 (select it in hPanel).

**No SSH (File Manager and phpMyAdmin only):** run `bash scripts/make-hostinger-package.sh`, then follow `docs/DEPLOY-HOSTINGER-NO-SSH.md`. The script builds `deploy/hostinger_upload_final.zip`, which includes `vendor/`, the built assets, a root `.htaccess` that keeps `.env` and the source code out of reach, and a `.env` with a new app key. Run `bash scripts/make-hostinger-sql.sh` first to generate the database file `deploy/hostinger_upload_final.sql`; the package script refuses to build without it. The production database holds only the admin account, never test or demo accounts. All of these files hold secrets and stay out of git.

**With SSH:** see `docs/HOSTING-HOSTINGER.md`. Point the document root at `public/`, run `composer install --no-dev --optimize-autoloader`, then migrate and seed.

Either way: built assets in `public/build/` are committed, so the server needs no npm. Queue driver `database`, cache `file`, session `database`, and one cron job running `schedule:run` every minute.

## Status

Every module in the final build plan is built and tested: students, documents, catalogue, applications (list and board), messaging, appointments, the student portal, finance and payroll, reports, GDPR tools, backups and profile pictures. `docs/PLAN-GAP-AUDIT.md` lists the few deliberate differences and the items that need the owner (a Turnstile key, DNS for email, user testing).

## Project docs

- `docs/PROGRESS.md`: build progress tracker
- `docs/slices/*.md`: spec for each build slice
- `docs/DESIGN-LANDING.md`: landing page design brief
- `docs/HOSTING-HOSTINGER.md`: Hostinger deployment guide
