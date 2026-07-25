# DocuRoute

DocuRoute is a PHP and SQLite document-workflow prototype for recording business correspondence, assigning document access, routing items through signatory review, and tracking postal or email dispatch details.

> **Prototype status:** This codebase demonstrates the workflow and interface. It has known security limitations and must not be exposed to the public internet or used with real documents or credentials without further hardening. See [Security](#security) and [SECURITY.md](SECURITY.md).

## What it includes

- Document records with department, branch, addressee, signatory, subject, date, comments, and attachments
- Role-oriented screens for administrators, users, and dispatchers
- Per-document user-right assignments
- Signatory review and status transitions
- Postal courier and tracking metadata
- Search, filtering, pagination, and document history views
- Optional PHPMailer-based SMTP notification plumbing

## Technology

| Layer | Technology |
| --- | --- |
| Server | PHP 7.4 or newer |
| Database | SQLite through PDO |
| Email | PHPMailer 6.9 |
| Interface | Server-rendered HTML, CSS, JavaScript, jQuery, and Select2 |
| Web server | PHP development server or Apache with mod_rewrite |

## Project layout

| Path | Purpose |
| --- | --- |
| `login.php` | Authentication and role-based entry point |
| `admin.php` / `index.php` | Administrator and standard-user document views |
| `add.php` / `edit.php` | Document creation and editing |
| `dispatch.php` / `status.php` | Approval and dispatch workflow screens |
| `users.php` / `add_user.php` | User administration |
| `addfields.php` | Department, branch, address, and signatory setup |
| `dmsdb.db.sql` | SQLite schema |
| `uploads/` | Runtime document uploads; intentionally ignored by Git |

## Local setup

### Prerequisites

- PHP 7.4+ with PDO and PDO SQLite
- Composer
- SQLite 3 command-line tools, or another SQLite client

### 1. Install dependencies

~~~bash
composer install
~~~

### 2. Create the database

From the repository root:

~~~bash
sqlite3 dmsdb.db < dmsdb.db.sql
~~~

The schema intentionally contains no people, passwords, company data, or sample credentials. Before the interface can be used, populate the lookup tables (`Departments`, `Branch`, `Addresses`, and `Status`) and create an administrator plus its `UsersDept` and `UsersBranch` mappings.

The current authentication implementation uses legacy plaintext password storage. Use synthetic local-only credentials and complete the password-hashing migration described in [SECURITY.md](SECURITY.md) before any real deployment.

### 3. Configure the runtime

DocuRoute reads optional settings from web-server environment variables. It does not parse a local `.env` file by itself.

| Variable | Required | Purpose |
| --- | --- | --- |
| `DOCUROUTE_ALLOWED_EMAIL_DOMAIN` | No | Restricts login addresses to one domain; omit to allow any valid email address |
| `DOCUROUTE_ORGANIZATION_NAME` | No | Organization name in notification emails; defaults to `DocuRoute` |
| `DOCUROUTE_SMTP_HOST` | For email | SMTP server hostname |
| `DOCUROUTE_SMTP_PORT` | No | SMTP port; defaults to `587` |
| `DOCUROUTE_SMTP_USERNAME` | For email | SMTP account name |
| `DOCUROUTE_SMTP_PASSWORD` | For email | SMTP password or app password |
| `DOCUROUTE_SMTP_FROM` | For email | Sender address |
| `DOCUROUTE_SMTP_ENCRYPTION` | No | `tls` or `ssl`; defaults to `tls` |

Email notification calls are disabled in the current workflow. If they are re-enabled, configure every required SMTP variable in the process environment. Never commit credentials.

### 4. Run locally

~~~bash
php -S 127.0.0.1:8080
~~~

Open <http://127.0.0.1:8080/login.php>.

## Workflow

1. An administrator configures organizational lookup values and users.
2. A user creates a document, selects a signatory, adds dispatch details, and optionally attaches files.
3. Assigned users can view or edit the document according to the stored rights level.
4. A signatory advances the document through review.
5. A dispatcher records courier and tracking information for a signed document.
6. SQLite triggers and tracking tables record status changes.

## Security

This repository is suitable for code review and isolated local demonstrations only. Known gaps include plaintext password storage, missing CSRF protection, insufficient upload validation, and application data stored beneath the web root. Review [SECURITY.md](SECURITY.md) before running it.

If an SMTP credential is ever committed or otherwise exposed, revoke or rotate it immediately. Removing a value from a later commit does not invalidate the exposed credential.

## License

Copyright © 2026 Muhammad Zain Ul Abdin. All rights reserved. No license is granted to copy, modify, or redistribute this project.
