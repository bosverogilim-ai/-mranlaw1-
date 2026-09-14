# Prestige Law Chambers

Laravel web application for a boutique law firm. It covers public marketing, secure intake, role-based portals (administrator, attorney, client), case files, document vaults, consultation booking, and profile management.

## Roles

| Role | Value | Who |
| --- | --- | --- |
| Administrator | `1` | Firm principal. Full case, roster, schedule, and intake access. |
| Attorney | `2` | Licensed counsel with a bar profile, docket, and booking calendar. |
| Client | `3` | Retained or prospective client with portal, intake, and briefing access. |

Demo seed login: `admin@lawfirm.com` / `password` (after `php artisan db:seed`). Seeded lawyers and clients also use `password`.

---

## Feature catalog

### Public site
- **Firm homepage** with live roster stats (attorney, client, and matter counts) and featured active attorneys from the database.
- **About**, **Privacy Shield**, and **Terms of Engagement** pages.
- **Attorney directory** with search by name, specialty, bio, or bar number, plus practice-area filter.
- **Attorney profile pages** with biography, hourly rate (stored in cents), and open consultation windows.
- **Secure intake / contact form** with math CAPTCHA. Submissions become `pending` case files in the registry. Guest intakes may have no client account; signed-in clients sync their phone on the client profile.
- Mobile navigation for all public and authenticated links.

### Identity & security
- **Registration** as attorney (bar number + specialty) or client (phone + optional company).
- **Login** with math CAPTCHA, optional **remember me**, and session regeneration.
- **Forgot password** email link plus **reset password** form (also CAPTCHA-protected).
- **Logout** with session invalidation.
- Role-scoped data isolation on cases, documents, notes, slots, and appointments.
- Privileged case files stored on the private local disk (not the public web root).

### Dashboards
- **Administrator:** live counts for cases, attorneys, clients, pending intake, and pending briefings; intake queue; recent litigation; links to roster and case creation.
- **Attorney:** assigned docket with inline status updates, open slot count, upcoming briefings, schedule and case shortcuts.
- **Client:** retained matters, briefing list, attorney directory and intake shortcuts.

### Case management
- Role-filtered **litigation index**.
- **Search and status filter** (pending, open, won, lost, settled, closed).
- **Open a case file** (admin/attorney only) with unique case number, title, counsel, client, and discovery brief.
- **Case dossier** with description, counsel, and client entity.
- **Status updates** by assigned attorney or administrator (`pending` included for intake).
- **Admin reassignment** of counsel, client, and status on any matter, including guest intake files.
- Clients cannot create cases or change status.

### Evidence vault & docket notes
- **Upload** PDF, Word, image, text, or ZIP exhibits (max 10 MB) onto a case the user can access.
- Optional exhibit label; original filename used if omitted.
- **Download** through an authenticated route (private storage).
- **Delete** by admin, assigned attorney, or the original uploader.
- **Docket notes** timeline with author and timestamp for privileged internal comments.

### Consultations & appointments
- Attorneys (and admins) **publish consultation slots** with overlap protection.
- Clients **book** a future open slot from an attorney profile; notes are optional.
- Booking uses a transaction and row lock so two clients cannot take the same window.
- Appointment states: `pending`, `confirmed`, `completed`, `cancelled`.
- Attorneys/admins confirm, complete, or cancel; clients may cancel their own briefings.
- Cancelling **reopens** the slot for another booking.
- Booked slots cannot be deleted until the appointment is cancelled.

### Profiles & roster
- **Profile editor** for name, email, and optional password change.
- Clients: phone and company.
- Attorneys: bar number, specialty, bio, hourly USD rate, and **directory visibility**.
- **Admin user roster** listing every account with role and profile summary.

### Existing platform capabilities
- Laravel 13 routing, Eloquent, migrations, factories, and seeders.
- Database sessions, cache, and queues (see `.env.example`).
- Tailwind (CDN) + Cinzel / Plus Jakarta Sans branding.

---

## Local setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Or:

```bash
composer run setup
php artisan db:seed
composer run dev
```

`composer run dev` starts the HTTP server, queue listener, log tail, and Vite.

SQLite is the default database (`database/database.sqlite`).

---

## Main routes

| Method | Path | Purpose |
| --- | --- | --- |
| GET | `/` | Homepage |
| GET | `/attorneys` | Attorney directory |
| GET | `/attorneys/{user}` | Attorney profile + booking |
| GET/POST | `/contact` | Secure intake |
| GET/POST | `/register`, `/login` | Identity |
| GET/POST | `/forgot-password`, `/reset-password/{token}` | Password recovery |
| GET | `/dashboard` | Role dashboard |
| GET/PUT | `/profile` | Profile |
| GET | `/cases` | Case index (search/filter) |
| GET/POST | `/cases/create`, `/cases` | Open case |
| GET | `/cases/{legalCase}` | Dossier, vault, notes |
| PATCH | `/cases/{legalCase}/status` | Status |
| PATCH | `/cases/{legalCase}/assign` | Admin assignment |
| POST/GET/DELETE | `/cases/{legalCase}/documents` | Evidence vault |
| POST | `/cases/{legalCase}/notes` | Docket notes |
| GET/POST/PATCH | `/appointments` | Briefings |
| GET/POST/DELETE | `/slots` | Consultation calendar |
| GET | `/admin/users` | Admin roster |

---

## Data model (high level)

- `users` — name, email, password, `role`
- `lawyer_profiles` — bar number, specialty, bio, hourly rate (cents), active flag
- `client_profiles` — phone, company
- `legal_cases` — number, title, description, lawyer, optional client, status
- `case_documents` — vault files + uploader
- `case_notes` — docket comments
- `consultation_slots` — attorney availability
- `appointments` — booked slot, client, status, notes

Intake cases may have a `null` client until an administrator assigns a retained account.

---

## Let's Build Something Exceptional

I'm actively open to: **Remote Senior Full-Stack Roles** · **Freelance Contracts** · **Technical Partnerships** · **Long-Term Collaborations**

in **Laravel** · **WordPress** · **React/Next.js** · **AI-powered Platforms** · **Security Audits** · **SaaS Architecture**

- Timezone: **UTC+6 (Dhaka/Rangpur)** — flexible overlap for US, EU & Asia
- Available: **Immediately** · Production-first · Fast delivery · Transparent communication

| Platform | Link |
| --- | --- |
| Portfolio | [imrandev.bd](https://imrandev.bd) |
| LinkedIn | [linkedin.com/in/imranbru99](https://linkedin.com/in/imranbru99) |
| GitHub | [github.com/imranbru99](https://github.com/imranbru99) |
| X / Twitter | [@imrandev_bd](https://x.com/imrandev_bd) |
| YouTube | [@ImranDevBD](https://youtube.com/@ImranDevBD) |
| Instagram | [@imranbru99](https://instagram.com/imranbru99) |
| Facebook | [ExpertImranDev](https://facebook.com/ExpertImranDev) |
| TikTok | [@imrandev_bd](https://tiktok.com/@imrandev_bd) |
| Threads | [@imranbru99](https://www.threads.net/@imranbru99) |
| Pinterest | [@imrandev_bd](https://pinterest.com/imrandev_bd) |
| WhatsApp | [+880 1576-918420](https://wa.me/8801576918420) |
| Email | [me@imrandev.bd](mailto:me@imrandev.bd) |
| All Links | [linktr.ee/ExpertImranDev](https://linktr.ee/ExpertImranDev) |

> "Security isn't an add-on — it's the foundation. Scale, speed, and trust drive every line of code I write."
>
> — **Imran Ahmed**
