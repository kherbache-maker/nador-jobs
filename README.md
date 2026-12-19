# Nador Jobs

A full-stack web platform connecting students with local internship and job opportunities in Nador, Morocco — built with **PHP**, **MySQL (PDO)**, **modern CSS**, and **vanilla JavaScript**, featuring **French / Arabic (RTL) / English** support and **Light / Dark mode**.

## Key Features

**General & UI/UX**
- Modern responsive landing page with live platform statistics and latest offers preview
- Trilingual interface (**FR** default, **AR** with full RTL layout, **EN**) persisted via session and cookie
- Light & Dark theme toggle persisted in `localStorage`
- Mobile-friendly frosted-glass navigation bar with animated drawer
- Custom toast notifications, confirmation modals, and offer details modal

**Students**
- Role-based registration and login with password strength indicator
- Personal dashboard with KPI cards (available offers, applications, accepted, pending)
- Live instant search, city filter chips, and clear **"Already applied"** status badges
- Drag & drop **PDF CV upload** (client + server validation, auto-replacement of previous file)
- Secure CV preview and real-time application status tracking

**Companies**
- Company registration and login
- Personal dashboard with recruitment KPIs and recent applications
- Full CRUD for internship offers with applicant count per offer
- Received applications management with **status filter tabs** (`All`, `Pending`, `Accepted`, `Rejected`) and live search
- Secure PDF CV viewer restricted strictly to candidates who applied to the company's offers

## Security Highlights

- Passwords hashed with `password_hash()` and verified with `password_verify()`
- Prepared statements everywhere (`PDO::ATTR_EMULATE_PREPARES => false`)
- Output escaping via shared `e()` helper (`htmlspecialchars` with `ENT_QUOTES`)
- **CSRF token protection** on every state-changing `POST` form
- Session hardening (`HttpOnly`, `SameSite=Lax`, `session_regenerate_id(true)` on login)
- Role-based access control and strict ownership checks on offers, status updates, and CV viewing
- `uploads/cv/.htaccess` blocking direct browsing and execution; files served through `view_cv.php` after authorization
- Real MIME type (`finfo`) and 2 MB size validation for PDF uploads
- Production-safe database error handling (no raw SQL/credentials exposed)

## Tech Stack

- **Backend:** PHP 8+, MySQL / MariaDB (PDO)
- **Frontend:** HTML5, Custom CSS3 (CSS variables, logical properties for RTL, responsive grids), Vanilla JavaScript (ES6+)
- **Architecture:** Shared modular includes (`bootstrap.php`, `lang.php`, `head.php`, `navbar.php`, `footer.php`) — zero build step required

## Local Installation (XAMPP)

1. Install XAMPP and start **Apache** and **MySQL**
2. Clone this repository into `C:\xampp\htdocs\`
   ```bash
   git clone https://github.com/kherbache-maker/nador-jobs.git Nador_jobs
   ```
3. Import `database/schema.sql` using phpMyAdmin
4. Open `http://localhost/Nador_jobs/`

## Deployment Notes (InfinityFree / Shared Hosting)

- Upload project files to `htdocs/` via FTP
- Keep your hosting database credentials in `config/db.php` (do **not** overwrite it with local XAMPP defaults)
- Keep existing uploaded files inside `uploads/cv/` and ensure `uploads/cv/.htaccess` is uploaded

## Author

**Youssef Kherbache** — Digital Development Student, CMC Nador
