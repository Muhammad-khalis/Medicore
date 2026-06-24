# MediCore — Hospital Management System
## Laravel Project — Complete Setup Guide

---

## ⚡ Quick Start (3 steps)

```bash
# 1. Create a new Laravel project and copy files
composer create-project laravel/laravel medicore
cd medicore

# 2. Copy all files from this package into your Laravel root

# 3. Run setup
php artisan migrate --seed
php artisan serve
```
**Login:** `admin@medicore.com` / `password`

---

## 📁 File Structure (copy these files)

```
medicore/
├── app/
│   ├── Http/Controllers/
│   │   ├── Auth/AuthController.php        ← Login, Register, Logout
│   │   ├── DashboardController.php        ← Stats + Charts
│   │   ├── PatientController.php          ← Full CRUD
│   │   ├── DoctorController.php           ← Full CRUD
│   │   └── AppointmentController.php      ← Full CRUD + status
│   └── Models/
│       ├── User.php                       ← With role field
│       ├── Patient.php                    ← With age accessor
│       ├── Doctor.php
│       └── Appointment.php
├── database/
│   ├── migrations/                        ← Create 4 separate files (see below)
│   └── seeders/DatabaseSeeder.php         ← 1 admin + 5 doctors + 8 patients
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php                  ← Main layout with sidebar
│   │   └── auth.blade.php                 ← Split-panel auth layout
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── dashboard/index.blade.php          ← Stats + Bar & Doughnut charts
│   ├── patients/
│   │   ├── index.blade.php               ← Search + filter + table
│   │   ├── form.blade.php                ← Create & Edit
│   │   └── show.blade.php                ← Profile + history
│   ├── doctors/
│   │   ├── index.blade.php
│   │   └── form.blade.php
│   └── appointments/
│       ├── index.blade.php
│       └── form.blade.php
└── routes/web.php                         ← All routes

```

---

## 🗄️ Create Migrations

Create 4 files in `database/migrations/` (see ALL_MIGRATIONS_REFERENCE.php for schema):

**File 1:** `2024_01_01_000001_create_users_table.php`
```php
// Add 'role' string column to standard users migration
$table->string('role')->default('receptionist');
```

**File 2:** `2024_01_01_000002_create_patients_table.php`
```php
Schema::create('patients', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->nullable()->unique();
    $table->string('phone');
    $table->date('date_of_birth');
    $table->enum('gender', ['male', 'female', 'other']);
    $table->string('blood_group', 5);
    $table->text('address')->nullable();
    $table->string('emergency_contact')->nullable();
    $table->text('allergies')->nullable();
    $table->text('medical_history')->nullable();
    $table->timestamps();
});
```

**File 3:** `2024_01_01_000003_create_doctors_table.php`
```php
Schema::create('doctors', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('phone');
    $table->string('specialization');
    $table->string('qualification')->nullable();
    $table->unsignedTinyInteger('experience_years')->default(0);
    $table->enum('status', ['active', 'inactive'])->default('active');
    $table->timestamps();
});
```

**File 4:** `2024_01_01_000004_create_appointments_table.php`
```php
Schema::create('appointments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
    $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
    $table->dateTime('appointment_date');
    $table->text('reason');
    $table->text('notes')->nullable();
    $table->enum('status', ['pending','confirmed','completed','cancelled'])->default('pending');
    $table->timestamps();
});
```

---

## ⚙️ .env Setup

```env
APP_NAME=MediCore
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medicore_db
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
```

---

## 🛡️ Security Features Implemented

| Feature | How |
|---------|-----|
| CSRF Protection | `@csrf` on every form |
| SQL Injection | Laravel Eloquent ORM (parameterized) |
| XSS Prevention | Blade `{{ }}` auto-escapes output |
| Auth Middleware | `Route::middleware('auth')` protects all routes |
| Password Hashing | `Hash::make()` with bcrypt |
| Session Regeneration | On login/logout |
| Input Validation | Server-side rules in every controller |
| Mass Assignment | `$fillable` on every model |

---

## ✅ HCI Principles Applied

| Principle | Implementation |
|-----------|----------------|
| **Visibility** | Active nav link highlighted, badge shows pending count |
| **Feedback** | Flash alerts (success/error) auto-dismiss after 4s |
| **Error Prevention** | Client + server validation, confirmation dialogs for deletes |
| **Consistency** | Same button styles, card patterns, color system throughout |
| **Affordance** | Clear icons + labels on all actions |
| **Minimal Memory Load** | Search filters, status badges, breadcrumb navigation |
| **Accessibility** | Semantic HTML, keyboard-focusable, proper labels |
| **Flexibility** | Responsive layout, paginated tables, search + filter |

---

## 📦 Features Checklist

- [x] Secure Authentication (Login / Register / Logout)
- [x] Role-based user system (admin, doctor, receptionist, nurse)
- [x] Dashboard with live stats + Chart.js bar + doughnut charts
- [x] Patient CRUD (create, read, update, delete) + search + filter
- [x] Doctor CRUD + specialization, status management
- [x] Appointment CRUD + status workflow (pending → completed)
- [x] HCI-compliant design (feedback, consistency, error prevention)
- [x] CSRF, XSS, SQL injection protection built-in
- [x] Database seeder with realistic Pakistani patient data
- [x] Mobile responsive sidebar layout
