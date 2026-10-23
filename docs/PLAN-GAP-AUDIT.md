# Plan gap audit: Education Consultancy CRM Final Build Plan vs this repo

Checked against: the Laravel CRM in this repo (tables, routes, controllers, commands, slice status).
Status key: **Done** (built and tested), **Partial** (some of it exists), **Missing** (no table, route or screen), **Not verified** (not checked yet).

Note on stack: the plan asks for plain PHP with Bootstrap. This repo is Laravel with Tailwind, which CLAUDE.md requires. Items below are judged on behaviour, not on framework.

## Phase 0: Foundation
| Item | Status | Notes |
| --- | --- | --- |
| Login, logout, roles, RBAC | Done | 3 roles, 38 permissions, policies |
| Login lockout (5 tries, 15 min) | Done | `login_histories`, lockout in auth |
| Public ID generator (STU/CON/ADM) | Partial | `uid_counters` gives GC-YYYY-0000 references, not STU-/CON-/ADM- IDs |
| Account status (pending, active, suspended, archived) | Partial | Candidate `archived_at` and user suspension exist; no `pending_verification` status |
| Admin 2FA (TOTP, recovery codes) | Done | Slice 01 |
| Encrypted secrets (passport, bank, 2FA) | Missing | Passport numbers stored as plain text |
| CSP and security headers | Not verified | |

## Phase 1: Accounts and profiles
| Item | Status | Notes |
| --- | --- | --- |
| Home/International question at registration | Missing in Laravel | Built in the plain-PHP project only. Candidate form now has it (done this session) |
| Email verification before first login | Not verified | |
| Password reset | Done | Laravel password reset routes |
| My Account page with tabs (profile, security, privacy) | Partial | `/profile` exists; privacy tab (data export, delete request) missing |
| Profile picture (re-encode to 400px WebP) | Missing | |
| Student profile completion % | Partial | `ProfileCompleteness` service, documents part was stubbed |
| Consent records | Done | `gdpr_consents` |

## Phase 2: Documents
| Item | Status | Notes |
| --- | --- | --- |
| Document types admin screen | Done | Admin > Document Fields: applies to, accepted types, size, required, expiry; field name locked once files exist |
| Per-field upload with renaming `{ID}_{field}_v{n}_{time}.{ext}` | Done | Uses the GC- student reference as the ID; download name is the renamed file |
| Versions, verify, reject, reverse | Done | `document_versions`, verify/reject/reverse routes |
| Expiry dates and expiry check | Done | `CheckDocumentExpiry` command |
| Student-only extra document request | Done | `document_requests` |
| Secure download via permission check and access log | Done | `document_access_logs` |
| Finfo type check, server-made names, outside public folder | Done | Tested: PHP code named `.pdf` is refused |

## Phase 3: Universities and courses
| Item | Status | Notes |
| --- | --- | --- |
| Universities, destinations (countries) | Done | |
| Courses, intakes, course-intake deadlines | Done this session | Catalogue browse with filters, 60-day deadlines |
| Study levels, subjects | Done this session | |
| Scholarships | Partial | Table only, no screens |
| Countries and cities as separate tables | Missing | Destinations act as countries |
| University contacts and campuses | Missing | |
| Media library | Missing | |
| Required documents per course | Missing | Plan says `course_documents` table |
| Student-facing browse with Eligible badge | Missing | Public courses page is static |

## Phase 4: Leads, students and assignment
| Item | Status | Notes |
| --- | --- | --- |
| Lead capture, convert to candidate | Done | Slice 03 |
| Duplicate check | Done | Duplicate finder |
| Round-robin assignment with stored pointer | Not verified | |
| Assignment history | Done | `candidate_assignments` |
| Consultant sees assigned students only | Done | Scoped queries and tests |
| Spam protection on public forms (honeypot, Turnstile, rate limit) | Partial | Honeypot exists; Turnstile and rate limit not verified |
| Guardians table | Missing | |
| Contact log (calls, WhatsApp, emails) | Partial | `lead_activities` covers leads only |

## Phase 5: Applications
| Item | Status | Notes |
| --- | --- | --- |
| Applications, status history, notes, tasks | Done | Slice 07 routes |
| Pipeline statuses from the plan (14 steps) | Not verified | |
| Kanban with mobile fallback | Missing | |
| Application detail page with timeline and chat | Partial | Detail exists; chat missing |

## Phase 6: Messaging, tasks, notifications, appointments
| Item | Status | Notes |
| --- | --- | --- |
| Tasks | Done | `tasks` table, complete route |
| Messaging threads | Missing | No messages table |
| Internal notes hidden from student | Partial | `application_notes` |
| In-app notifications and bell | Missing | |
| Email queue | Missing | Laravel mail is sent directly, not from a queue table |
| Appointments and availability | Missing | No tables |

## Phase 7: Finance and payroll
| Item | Status | Notes |
| --- | --- | --- |
| Commission engine (rate and split copied per row) | Missing | No table |
| Invoices, payments, receipts | Missing | No tables |
| Salary logs and payslip PDF | Missing | No tables |
| Consultant earnings page | Missing | |

## Phase 8: Reports, settings, GDPR
| Item | Status | Notes |
| --- | --- | --- |
| Settings | Done | `settings` |
| Audit log viewer | Done | `audit_logs`, audit route |
| Reports (charts, CSV and Excel export) | Partial | Dashboard numbers exist; exports not verified |
| Data export for a student (ZIP) and deletion request | Missing | |
| Consent history | Done | `gdpr_consents` |
| Backups (nightly dump, restore test) | Missing | No backup_log, no backup command |

## Phase 9: Hardening and launch
| Item | Status | Notes |
| --- | --- | --- |
| Security review | Missing | Not done |
| Responsive test on five screen sizes | Partial | Checked at 390 and 1440 for login and admin pages only |
| Load test with sample data | Missing | |
| Email deliverability (SPF, DKIM) | Missing | Hostinger setup, not in repo |
| Hostinger SQL import | Done this session | Plain-PHP project: `database/hostinger/01-complete-schema.sql` |

## Design (added in this session)
| Item | Status |
| --- | --- |
| Serif design tokens applied to CRM | Done |
| Split-layout login | Done |
| Student type on candidate records | Done |

## Summary
- Missing entirely: messaging, appointments, finance (commission, invoices, payroll), profile pictures, the data export and deletion request, backups, student-facing course browse, guardians, and passport encryption in the Laravel CRM.
- Step 1 (documents) done on 2026-10-22: renamed storage, per-field rules, document fields admin screen, staff extra fields and attachments.
- The plain-PHP project in `/Users/ahsam/Downloads/global-consultancy-crm` covers only Phases 0 and 1 of the plan. Its sign-in, registration, profile and photo features are not in the Laravel CRM.
