# Plan gap audit: Final Build Plan vs this repo

Last updated after the build session that completed steps 1 to 6.
Status key: **Done** (built and covered by tests), **Partial**, **Not built**, **Decision** (deliberate difference from the plan).

The plan asks for plain PHP with Bootstrap. This repo is Laravel with Tailwind, as CLAUDE.md requires; items are judged on behaviour.

## Done
| Area | What exists |
| --- | --- |
| Access | Login with lockout, admin TOTP 2FA, email verification, password reset, 3 roles, permission table, policies on every action |
| Students | Home or international type with matching fields; extra staff fields; attachments (any safe file, 20 MB); guardians and sponsors; contact log; profile completeness; duplicate check |
| Security | Passport numbers encrypted at rest, exact-match lookup by keyed hash, masked on screen; private file storage; per-field upload checks by real content |
| Documents | Document fields admin screen (applies to, types, size, required, expiry); renamed storage `{ID}_{field}_v{n}_{time}.{ext}`; versions; verify, reject, reverse; expiry check; access log |
| Catalogue | Universities with contacts and campuses; courses with levels, subjects, intakes, deadlines and required documents; scholarships; eligibility check against a student's IELTS and GPA |
| Leads | Capture, duplicate check, load-based assignment, conversion |
| Applications | Full status flow with history, notes, tasks, required-document checklist; board view by stage with drag and drop and a status menu on every card |
| Messaging | One thread per student, optional application link, internal notes hidden from students, bell and email notifications |
| Appointments | Consultant weekly hours, staff booking, student self-booking of open slots, clash protection, .ics invite, 24-hour reminder |
| Student portal | Overview, applications, documents, appointments, messages, invoices, privacy; account page inside the portal |
| Finance | Commission engine (rate and split copied per row), approve and pay; invoices with lines, payments and PDF; payroll with locking after payment and payslip PDF; pay terms per consultant; own earnings page |
| Reports | Students by type, applications by status, enrolments by intake, lead sources, document backlog, revenue by month, consultant conversion; CSV and Excel; consultants see their own figures |
| GDPR | Student data export as ZIP; deletion requests approved by an admin (anonymise, keep invoices) |
| Backups | Nightly PHP database backup to private storage, pruning, admin download |
| Profile pictures | 400px WebP re-encode, private storage, visibility rules |
| Hosting | Scheduler drains the database queue every minute (no Supervisor on Hostinger); `database/hostinger_upload_final.sql` for phpMyAdmin |

## Decisions (differences from the plan)
| Item | Decision |
| --- | --- |
| Public IDs `STU-`, `CON-`, `ADM-` | Kept the CRM's existing `GC-YYYY-0000` student reference; staff have no public code. Changing it would renumber every record. |
| Round-robin pointer | Leads go to the consultant with the fewest open leads instead; fairer than a fixed rotation. |
| Bootstrap 5.3 | Tailwind kept, per CLAUDE.md. |
| Student document upload in the portal | Not built: students send documents through messages or at appointments. Needs a decision on how much students may upload. |

## Not built
| Item | Note |
| --- | --- |
| Cloudflare Turnstile on public forms | Needs a Turnstile site key from the owner. The honeypot is in place. |
| Load test and user testing | Owner activities before launch. |
| Email deliverability (SPF, DKIM) | Hostinger DNS settings, outside the code. |
