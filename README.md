# ThesisFinder

A thesis & project finder for university students and faculty.
Students browse open theses and propose projects, teachers post supervision
slots, and everyone messages and reviews team requests in one place.

## Stack

- **PHP 8.1+** (no framework — procedural with light controller/model classes)
- **MySQL 8 / MariaDB**, accessed via PDO with prepared statements
- **PHPMailer** for Gmail SMTP email verification
- Hand-written **HTML5 / CSS3** (custom design system) with minimal vanilla JS
- Inter + Fraunces from Google Fonts, Lucide icons inline as SVG

No CSS framework. No JavaScript framework.

## Project layout

```
public/                    web root (point Apache or `php -S` here)
  index.php                front controller (POST routes + clean URLs)
  pages/                   .php pages — wired to the DB
  assets/css|js|img        static assets
  partials/                copy-paste HTML snippets
app/
  config/  db.php · mail.php · env.php
  controllers/             Auth, Profile, Project, TeamRequest, Message
  models/                  User, Profile, Project, TeamRequest, Message
  helpers/                 auth · csrf · validation
database/
  schema.sql               CREATE TABLE — derived from the normalized PDF
  seed.sql                 5 teachers, 15 students, 10 projects, requests, chat
.env.example               copy to .env and fill in
composer.json
PROGRESS.md                build tracker
```

## Getting started locally

### 1. Clone and install dependencies

```bash
git clone <repo-url> alter-370
cd alter-370
composer install
```

### 2. Create the database

```bash
mysql -u root -p -e "CREATE DATABASE thesisfinder CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p thesisfinder < database/schema.sql
mysql -u root -p thesisfinder < database/seed.sql
```

> All seeded users have password `password123`.

### 3. Configure `.env`

```bash
cp .env.example .env
# Edit .env with your DB credentials and Gmail App Password
```

### 4. Configure Gmail SMTP (App Password)

`MAIL_PASS` must be a Google **App Password**, *not* your account password.

1. Enable 2-Step Verification on the sending Google account.
2. Visit <https://myaccount.google.com/apppasswords> → create an app password
   (name it e.g. "ThesisFinder Local").
3. Paste the 16-character password (no spaces) into `MAIL_PASS` in `.env`.
4. Set `MAIL_USER` and `MAIL_FROM_ADDR` to the sending Gmail address.

### 5. Run

#### Option A — built-in PHP server

```bash
php -S localhost:8000 -t public public/index.php
```

Then open <http://localhost:8000/>.

#### Option B — XAMPP / Apache

Put the project under `htdocs/` and visit
`http://localhost/alter-370/public/pages/index.php`.

`public/index.php` is the front controller; pages also work via direct URLs
under `/pages/*.php`.

## Try it

1. Visit `/pages/register.php` and create a student account
   (use a real email if you want the verification email to arrive).
2. Click the link in the verification email (or seed in the DB and use
   `password123` for the seeded accounts).
3. Log in, browse projects, send a join request, exchange messages.

## Security

Implemented:
- Bcrypt password hashing (`password_hash` / `password_verify`)
- Session ID regeneration on login; HttpOnly + SameSite=Lax cookies
- Per-account login rate-limiting (5 fails → 15-minute lockout)
- CSRF tokens on every state-changing form (`csrf_field()` / `verify_csrf()`)
- Prepared statements on every query (no string concatenation)
- HTML escaping via `e()` on all user-rendered output
- Email verification gate on login

Not implemented (out of scope):
- Forgot-password flow
- File uploads (avatars / attachments)
- Per-IP rate-limiting

## Database schema

Derived directly from `normalization_schema-_feedback.pdf`:

- `user` (supertype) → `student` / `teacher` (disjoint subtypes)
- `work` (= project / thesis), `project_status` (weak),
  `student_join_project` (M:N student↔project)
- `team_request`, `team_request_status`
- `message`, `sends_receives` (bridge to a request thread)
- Multi-valued attributes:
  `user_previous_work`, `user_project_interest`,
  `user_project_skill`, `user_thesis_interest`,
  `teacher_project_interest`, `teacher_thesis_interest`,
  `teacher_thesis_slot`

See `database/schema.sql` for the full DDL.

## Build progress

See `PROGRESS.md` for a checkbox-by-checkbox status of Phase 1 (frontend)
and Phase 2 (backend).
