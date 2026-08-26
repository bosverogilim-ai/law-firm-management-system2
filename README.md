<h1 align="center">⚖️ Legal Practice Management Platform</h1>

<p align="center">
  A complete, production-grade platform for a law firm — public marketing website,
  staff management dashboard, and a secure client portal — built as a single Laravel application.
</p>

<p align="center">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white">
  <img alt="Database" src="https://img.shields.io/badge/Database-SQLite%20%2F%20MySQL-003B57?logo=sqlite&logoColor=white">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-green.svg">
  <img alt="Status" src="https://img.shields.io/badge/Status-Production-brightgreen.svg">
</p>

---

## 📖 Overview

This is a **single Laravel application that runs three connected products** for a professional
law firm:

1. **Public marketing website** — a fully CMS-driven site (practice areas, attorneys, case results,
   blog, testimonials, careers, locations) with working enquiry, consultation, newsletter and
   job-application forms.
2. **Staff & admin dashboard** — 40+ back-office modules covering case management, CRM, invoicing,
   HR, reporting, compliance and content management.
3. **Secure client portal** — where each client sees **only their own** cases, documents,
   invoices, appointments and messages.

The platform ships with a role-based access system, an audit trail, a workflow-automation engine,
a section-based page builder, and confidential document handling kept off the public web root.

> Built as a real client engagement and shared here as a portfolio reference.

---

## 🖼️ Screenshots

| Public Website | Admin Dashboard | Client Portal |
|---|---|---|
| ![Home](user-guide/screenshots/home.png) | ![Dashboard](user-guide/screenshots/admin-dashboard.png) | ![Client Dashboard](user-guide/screenshots/client-dashboard.png) |
| ![Practice Areas](user-guide/screenshots/practice-areas.png) | ![Matters](user-guide/screenshots/admin-matters.png) | ![Client Documents](user-guide/screenshots/client-documents.png) |
| ![Blog](user-guide/screenshots/blog.png) | ![Invoices](user-guide/screenshots/admin-invoices.png) | ![Client Invoices](user-guide/screenshots/client-invoices.png) |

<p align="center"><em>68 module screenshots and a full user guide live in <code>/user-guide</code>.</em></p>

---

## ✨ Features

### Public website (CMS-driven)
- Home, About, Practice Areas (+ detail), Attorneys (+ profile), Case Studies (+ detail),
  Testimonials, Blog (search / categories / detail), FAQs, Contact, Consultation booking,
  Careers (+ apply), Resources, Office Locations, custom 404.
- Working, validated, CSRF-protected forms: contact enquiry, consultation booking,
  newsletter subscription, career application (with résumé upload).
- **Section-based page builder** — every page is broken into editable sections (hero slider,
  about, features, CTA, etc.) with visibility toggles and per-section image uploads.

### Admin dashboard (`/admin`)
- **Management dashboard** — active cases, clients, revenue, outstanding balances, pending
  consultations, enquiries, leads, tasks, appointments and upcoming deadlines.
- **Case management** — clients, matters (team, notes, court dates, deadlines, documents, tasks),
  case reference numbers and a status workflow.
- **CRM & marketing** — contact enquiries, consultation bookings, leads pipeline, referrals,
  follow-up reminders, newsletter, email campaigns, announcements.
- **Finance** — invoices (line items, payments, print/PDF, email), expense tracking, revenue reports.
- **HR** — leave requests (approve/reject), attendance register, performance reviews.
- **Documents** — repository with **version history**, templates & precedents, secure download.
- **Governance** — audit logs, activity feed, conflict-of-interest checks, compliance register
  (AML / KYC / GDPR), workflow automation rules, knowledge base.
- **Content management** — full CRUD (with image upload, SEO, active/featured/sort) for every
  public content type, plus site settings and branding.
- **Administration** — users & roles, branches, granular permissions.

### Client portal (`/client`)
- Dashboard, My Cases (+ detail with shared updates and documents), Appointments,
  secure Messaging, Documents (upload / download), Invoices (+ payment history), Notifications.
- **Every query is scoped to the authenticated client** — a client can never see another's data.

---

## 🛠️ Technology Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 13 (PHP 8.3) |
| Database | SQLite (zero-config default) — switchable to MySQL/PostgreSQL |
| Authentication | Native session auth + custom role middleware, granular permissions |
| Frontend (public) | Server-rendered Blade + a responsive template (Bootstrap, jQuery, Swiper/Owl/Slick, animate.css) |
| Admin / portal UI | Self-contained CSS, Themify icons |
| Exports | Print-to-PDF views (invoices / reports) + CSV (Excel-compatible) |
| Mail | Queue-ready mailables (contact ack, enquiry alert, consultation confirmation, invoice) |
| Tooling | Composer, Vite, Laravel Pint, PHPUnit |

**Architecture highlights**

- A config-driven abstract `CrudController` powers the 40+ admin content modules — subclasses
  declare only their columns and form fields.
- Confidential uploads (client documents, matter files, receipts, résumés) are stored on a
  **private disk outside the web root** and streamed only through authorization-checked
  controller actions.
- Image uploads are **validated and downscaled on the way in** to keep the app fast.
- A `WorkflowEngine` fires configurable rules on real model events (matter created, lead created,
  consultation booked, invoice overdue).
- An `Auditable` trait records create/update/delete with old/new values, IP and user.

---

## 📋 Requirements

- PHP **8.3+** (with `gd`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- Composer 2.x
- Node.js 18+ & npm (only if rebuilding front-end tooling)

---

## 🚀 Installation

```bash
# 1. Clone
git clone https://github.com/seunoseya44-tech/law-firm-management-system.git
cd law-firm-management-system

# 2. Install PHP dependencies
composer install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Create the SQLite database file
#    macOS/Linux:
touch database/database.sqlite
#    Windows (PowerShell):
#    New-Item database/database.sqlite -ItemType File

# 5. Build the schema and seed demo content + users
php artisan migrate:fresh --seed

# 6. Link storage for uploaded files
php artisan storage:link

# 7. Run
php artisan serve
# visit http://127.0.0.1:8000
```

### Using MySQL instead of SQLite
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=legal_platform
DB_USERNAME=root
DB_PASSWORD=
```
Create the database, then run `php artisan migrate:fresh --seed`.

---

## 🔑 Demo Credentials

After seeding, sign in at **`/login`** (password for all demo accounts: `password`):

| Role | Email | Lands on |
|------|-------|----------|
| Super Admin | `admin@valourchambers.com` | `/admin` |
| Admin | `manager@valourchambers.com` | `/admin` |
| Lawyer | `lawyer@valourchambers.com` | `/admin` |
| Staff | `staff@valourchambers.com` | `/admin` |
| Client | `client@valourchambers.com` | `/client/dashboard` |

> These are local seed accounts. Change all credentials before any real deployment.

---

## 🗂️ Folder Structure (highlights)

```
app/
  Http/Controllers/
    PublicController.php          # public website
    FormController.php            # public form handling
    Auth/AuthController.php       # login + role redirect + throttling
    Admin/                        # dashboard + generic CrudController + module controllers
    Client/PortalController.php   # client portal (own-records scoping)
  Http/Middleware/EnsureRole.php  # role-based access control
  Models/                         # 53 Eloquent models
  Services/WorkflowEngine.php     # event-driven automation
  Support/                        # PrivateFiles (confidential storage), Uploads (validate + resize)
database/
  migrations/                     # full schema (50+ tables, grouped by module)
  seeders/                        # roles, org, users, settings, website content, operations
resources/views/
  layouts/  partials/  pages/  admin/  client/  auth/  emails/
routes/{web,admin,client,console}.php
public/assets/                    # front-end template assets
user-guide/                       # 68 screenshots + full user-guide PDF
```

---

## 🔒 Roles & Permissions

Five seeded roles: `super-admin`, `admin`, `lawyer`, `staff`, `client`.

- Enforced by the `role:` middleware (`app/Http/Middleware/EnsureRole.php`).
- Granular permissions live in `permissions` / `permission_role`, checked via
  `$user->hasPermission('cases.manage')`.
- Super Admin bypasses all checks; clients are confined to `/client/*` and scoped to their own records.

---

## 🧭 Future Improvements

- Automated test suite (feature + unit coverage across modules).
- REST/JSON API layer for a mobile client.
- Two-factor authentication and a password-reset flow.
- Real-time notifications (WebSockets) for messaging and case updates.
- Stripe/Paystack online invoice payments.
- CI pipeline (Pint + PHPUnit) via GitHub Actions.

---

## 📄 License

Released under the [MIT License](LICENSE).

---

## 👨‍💻 Developer

**Senux** — full-stack web development.

- GitHub: [@seunoseya44-tech](https://github.com/seunoseya44-tech)
- Portfolio / contact: _add your website or email here_

<p align="center"><sub>Built with Laravel • Designed for real-world law-firm operations</sub></p>
