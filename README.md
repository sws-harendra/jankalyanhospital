# Jan Kalyan Charitable Emergency Hospital — Official Website & Admin CMS

**Run By Jan Kalyan Charitable Trust**

Full-stack **Laravel (PHP + Blade + Tailwind CSS v4 + Alpine.js + Lucide Icons + MySQL)** hospital website with a dynamic Admin Panel, SEO engine, enquiry management, and clean `frontend/` + `backend/` folder separation.

---

## Project Architecture

```text
jankalyanhospital/
├── frontend/                   # All Frontend Templates, Styles, JS & Brand Media
│   ├── views/
│   │   ├── layouts/            # Public & Admin master layouts
│   │   ├── components/         # Navbar, Footer, SEO Head, Breadcrumbs, Cards
│   │   ├── public/             # Home, About, Doctors, Specialities, Services, OPD, Facilities, Gallery, Contact, Appointment
│   │   ├── admin/              # Auth & all 19 Admin CMS modules
│   │   └── seo/                # Dynamic sitemap.xml & robots.txt views
│   ├── css/app.css             # Tailwind CSS v4 + Brand Theme Tokens
│   ├── js/app.js               # Alpine.js + Lucide Icons
│   └── images/logo.jpg         # Official Hospital Crest Logo
│
└── backend/                    # Full Laravel 13 PHP Backend, Database & Runtime
    ├── app/
    │   ├── Http/Controllers/   # Public/* & Admin/* Controllers
    │   ├── Http/Middleware/    # EnsureAdmin, SecurityHeaders
    │   ├── Http/Requests/      # Server-side form validation
    │   ├── Models/             # 17 Eloquent Models + Relationships
    │   ├── Providers/          # Shared hospital settings & nav composer
    │   └── Services/           # ImageUploadService, HospitalCacheService, SlugService
    ├── config/view.php         # Configured to render views from ../frontend/views
    ├── database/migrations/    # Complete MySQL schema (17 hospital & auth tables)
    ├── database/seeders/       # HospitalSeeder with demo/sample data
    ├── routes/web.php          # Public, SEO, Auth & Admin routes
    ├── storage/app/public/     # Uploaded & seeded images (linked to public/storage)
    ├── tests/Feature/          # Automated PHPUnit test suite
    └── vite.config.js          # Compiles ../frontend assets into public/build
```

---

## Installation & Setup Instructions

### 1. Prerequisites
- PHP 8.2+ (tested on PHP 8.6.1)
- Composer 2+
- MySQL 8+ / 9+
- Node.js 20+ & npm

### 2. Backend & Database Configuration
1. Enter the backend directory:
   ```bash
   cd backend
   ```
2. Install PHP & Frontend build dependencies:
   ```bash
   composer install
   npm install
   ```
3. Configure environment variables in `backend/.env` (copy from `.env.example` if fresh):
   ```env
   APP_NAME="Jan Kalyan Charitable Emergency Hospital"
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307        # Use 3306 on standard MySQL setups
   DB_DATABASE=jankalyanhospital
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Create the MySQL database:
   ```sql
   CREATE DATABASE jankalyanhospital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
5. Generate app key, link storage, build assets, migrate & seed:
   ```bash
   php artisan key:generate
   php artisan storage:link
   npm run build
   php artisan migrate --seed
   ```

### 3. Running Locally
```bash
cd backend
php artisan serve
```
- **Public Website**: `http://127.0.0.1:8000`
- **Admin Panel**: `http://127.0.0.1:8000/admin/login`

---

## Default Admin Login (Change Immediately After First Login)
- **URL**: `/admin/login`
- **Email**: `admin@jankalyanhospital.org`
- **Password**: `Admin@12345`

Update your password via **Admin Panel -> Admin Profile & Password**.

---

## Important Content Note
- All seeded statistics, sample doctor profiles, sample OPD charges, and sample testimonials are clearly marked as **Demo / Sample** placeholders.
- Replace all placeholder address, phone numbers, doctors, OPD timings, fees, and reviews from the **Admin Panel** before going live.
- Appointment enquiries remain in **Pending Staff Verification** (`pending_verification`) until hospital reception staff reviews and updates the status.

---

## Production Deployment Checklist
1. Set `APP_ENV=production` and `APP_DEBUG=false` in `backend/.env`.
2. Configure HTTPS `APP_URL`, production MySQL credentials, and SMTP mail (`MAIL_MAILER=smtp`) for password reset emails.
3. Point your Nginx / Apache document root strictly to `backend/public`.
4. Run production optimizations:
   ```bash
   cd backend
   npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   ```
5. Ensure `backend/storage` and `backend/bootstrap/cache` have writable permissions for the web server user (`www-data`).
