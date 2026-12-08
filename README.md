<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# RS ORANGETECH ERP & CMS — Production Deployment Guide

## Key Modules Included
- **Frontend Employee Login & Self-Service Portal**: `/login` → `/portal` (Profile, Personal KYC/Bank/PAN/Aadhaar edits, Document Uploads, Attendance Check-In/Out & Corrections, Leaves, Payslips, Announcements, Holidays, Resignation, Projects & Tasks, Notifications).
- **HR & Workforce Management**: Employees, Unique Employee IDs, Default/Generated Portal Passwords, Internship & IT Departments (`11` Departments, `46` Designations), Onboarding, Probation, Movements, Exit Lifecycle.
- **Payroll & Statutory Compliance**: Salary Structures, Monthly Payroll Runs (`Draft → Calculated → Reviewed → Approved → Paid`), Advances, Adjustments, PDF Payslips, Accounting Batches.
- **Finance, Accounting & Invoicing**: Double-Entry Chart of Accounts, General Ledger, Journal Entries, Bank/Cash Reconciliation, Budgets, P&L, Balance Sheet, Cash Flow, GST Invoicing & Reports.
- **Role-Based Access Control (RBAC)**: Strict module permissions, financial/salary data isolation, own-profile `Employment & Organization` and `Monthly Salary / CTC` edit lock, and `/admin` vs `/portal` role separation.

---

## 1. Environment & Storage Requirements (`.env`)

Ensure these values are set on the production server:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `FILESYSTEM_DISK=local` *(employee photos and KYC/identity documents—PAN Card, Aadhaar Card, Bank Proof—are stored privately under `storage/app/private/employee-photos/` and `storage/app/private/employee-documents/` and served only via authorized routes)*
- Optional: `DEFAULT_EMPLOYEE_PASSWORD=...` *(defaults to `Welcome@123` if omitted when auto-creating employee logins)*
- Confirm web/PHP user write permissions on `storage/` and `bootstrap/cache/`.
- Confirm `public/rslogo.png`, `public/css/admin.css`, `public/js/admin-ui.js`, and `public/css/site.css` are deployed (no separate Vite/npm build required for backend/portal assets).

---

## 2. Production Deployment Steps

SSH into the production server directory and run:

```bash
# 1. Enter maintenance mode & back up the production database first
php artisan down

# 2. Pull latest release
git pull origin <your-branch>

# 3. Run pending database migrations (includes 2026_12_08_000016_add_aadhaar_number_to_employees_table)
php artisan migrate --force

# 4. Run idempotent ERP reference seeders (safe to re-run; updates/skips duplicates)
php artisan db:seed --class=RolePermissionSeeder --force
php artisan db:seed --class=ItDepartmentDesignationSeeder --force
php artisan db:seed --class=LeaveTypeSeeder --force
php artisan db:seed --class=PayrollConfigurationSeeder --force
php artisan db:seed --class=FinanceSeeder --force

# 5. Clear stale caches and re-build production caches
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Bring application back online
php artisan up
```

---

## 3. Standard KYC & Banking Validation Rules
Applied uniformly in `App\Support\EmployeeKycRules` across both Employee Portal (`/portal/profile`) and Admin HR forms (`/admin/employees`):
- **Aadhaar Number**: 12 numeric digits starting with `2–9` (`/^[2-9][0-9]{11}$/`), spaces/hyphens normalized.
- **PAN Number**: 10 characters (`/^[A-Z]{5}[0-9]{4}[A-Z]$/`, e.g., `ABCDE1234F`), uppercased.
- **Bank Account Number**: 9 to 18 numeric digits (`/^[0-9]{9,18}$/`), spaces/hyphens normalized.
- **IFSC Code**: 11 characters (`/^[A-Z]{4}0[A-Z0-9]{6}$/`, e.g., `KKBK0005295`), uppercased.

---

## 4. Post-Deployment Smoke Verification
1. Visit `/login`, sign in as an `Employee` account, and verify redirect to `/portal`.
2. Open `/portal/profile/edit` and confirm:
   - `Employment & Organization` is read-only (`Read-only on own profile (Managed by HR)`) and `Monthly Salary / CTC (₹)` is not editable.
   - Standard Aadhaar, PAN, Bank Account Number, and IFSC validation enforces valid formats.
3. Open `/portal/profile?tab=documents` and confirm uploading and downloading `Aadhaar Card`, `PAN Card`, and `Bank Proof / Cancelled Cheque` works cleanly under `/portal/*` URLs.
4. Visit `/admin/roles` as Super Admin and confirm role access toggles (`Backend Allowed` vs `Portal Only`) save cleanly, and verify an `Employee` user receives `403` on `/admin/roles`, `/admin/users`, `/admin/invoices`, and `/admin/finance/dashboard`.

---

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
