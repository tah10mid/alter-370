# Project Progress Tracker

## Phase 1 — Frontend (HTML / CSS / minimal JS) ✅ DONE
- [x] Project scaffolding & folder structure
- [x] Design system (colors, typography, components)
- [x] Landing page
- [x] Login page
- [x] Register page (with role selection: student / teacher)
- [x] Email verification page
- [x] Student dashboard
- [x] Teacher dashboard
- [x] Profile page (view + edit)
- [x] Browse projects / theses page (with filters)
- [x] Project detail page
- [x] Create project page
- [x] Team request page
- [x] Messages / inbox page
- [x] My projects page
- [x] 404 / error pages

## Phase 2 — Backend (PHP + MySQL) ✅ DONE
- [x] MySQL schema file (based on normalized schema PDF)
- [x] Seed / sample data (5 teachers, 15 students, 10 projects, requests, chat)
- [x] DB connection layer (PDO, prepared statements only)
- [x] Auth: register + login + session (CSRF + ID rotation + lockout)
- [x] Gmail SMTP email verification (PHPMailer)
- [x] Profile CRUD (with multi-valued attributes via tag inputs)
- [x] Project CRUD (incl. required skills as multi-value)
- [x] Team request flow (create / accept / reject / cancel + auto-join)
- [x] Messaging (threads, unread counts, mark-read on view)
- [x] Search / filter endpoints (Browse: q, type, status, dept, supervisor, skill)
- [x] Wire every frontend page to backend (every .html has a .php twin)

## Notes / Decisions

### Schema source (resolved)
All three PDFs read. Cross-referenced. The **normalized schema PDF** is the
authoritative source for table structure; the **EER** clarifies semantics
(User supertype, Student/Teacher disjoint specialization); **Schema-Final**
clarified `student_join_project` PK as `student_project_id`.

The task description's bulleted schema is consistent with the normalized PDF
and is used as the canonical reference. One extra column added:
`message.content` is required for messaging functionality (omitted in the
PDF figure but explicit in the task description).

### Tech choices
- **Frontend**: Hand-written HTML5/CSS3 with CSS custom properties.
  Inter (sans) + Fraunces (serif) from Google Fonts. Lucide icons inline as
  SVG. Vanilla JS only for menu toggle, tag inputs, modal toggles,
  client-side validation. Light theme primary, dark theme via `prefers-color-scheme`.
- **Backend**: PHP 8.1+ procedural with light controller/model classes,
  PDO + prepared statements throughout, PHPMailer for Gmail SMTP, bcrypt via
  `password_hash()`, CSRF tokens on every state-changing form, PRG pattern
  on POSTs, role-based guards via `require_login()` / `require_role()`.
- **Routing**: A small front controller in `public/index.php` with a clean-URL
  map; pages are also reachable directly under `public/pages/*.php`
  (XAMPP-friendly).

### Multi-valued attribute handling
Tag-input components in the UI; child tables (`user_project_skill`,
`user_thesis_interest`, `user_project_interest`, `user_previous_work`,
`teacher_project_interest`, `teacher_thesis_interest`, `teacher_thesis_slot`,
`work_skill`) on the backend with composite PKs and `ON DELETE CASCADE`.

### Design system
- Accent: indigo `#4f46e5` (hover `#4338ca`)
- Neutral ramp: 10-step slate from `#f8fafc` to `#0f172a`
- Semantic: success `#10b981`, warn `#f59e0b`, error `#ef4444`
- Spacing scale: 4 / 8 / 12 / 16 / 24 / 32 / 48 / 64 px
- Radii: 6 / 10 / 14 px
- Transitions: 150–250ms cubic-bezier(.4,0,.2,1)

### Pages preserved as static .html
The original static .html pages remain in `public/pages/` alongside their
.php twins, so the prototype is browsable without a database (for design
review). The .php files are the runtime source of truth.

## Known Issues / TODOs
- Forgot-password flow stubbed (link only, no implementation).
- File uploads (avatars / attachments) not implemented — out of scope.
- Login rate-limit is per-account (5 fails → 15-minute lockout); production
  would warrant per-IP and exponential backoff.
- Dark theme follows `prefers-color-scheme`; no manual toggle.
- The `work_skill` table is an addition (not in the PDF) but is consistent
  with the multi-valued attribute pattern and is required for skill-based
  filtering.
