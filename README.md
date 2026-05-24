# AgriTrek — Precision Clustering of Aerial Objects Using Trajectory Analysis

## 🌱 Project Overview

**AgriTrek** is a full-featured, Laravel-based agricultural management system implementing:

- ✅ Farmer Registry with Digital Identity Cards
- ✅ Land Record Management with GPS mapping
- ✅ Government Scheme Management & Applications
- ✅ Drone Upload → AI Object Detection → Trajectory Clustering
- ✅ REST API with Laravel Sanctum
- ✅ Role-based access (Admin / Farmer / Operator)
- ✅ Email notifications (Registration, Scheme status)
- ✅ Bilingual support (English / Hindi)
- ✅ Reports Engine (PDF/Excel export)
- ✅ Interactive Maps (Leaflet.js)
- ✅ Analytics Dashboard (Chart.js)

---

## 🚀 Setup Instructions

### 1. Requirements
- PHP >= 8.2
- MySQL 5.7+
- Composer
- Node.js & NPM

### 2. Clone & Install
```bash
cd "c:\Users\hrith\OneDrive\Desktop\laravel project\agritrek"
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agritrek
DB_USERNAME=root
DB_PASSWORD=your_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS=noreply@agritrek.com
MAIL_FROM_NAME="AgriTrek"
```

### 4. Database Setup
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5. Build Assets & Run
```bash
npm run dev
php artisan serve
```

Open: **http://localhost:8000**

---

## 🔑 Default Accounts

| Role     | Email                        | Password   |
|----------|------------------------------|------------|
| Admin    | admin@agritrek.com           | password   |
| Admin    | hrithiksingh050@gmail.com    | raj        |
| Farmer   | farmer@agritrek.com          | password   |
| Operator | operator@agritrek.com        | password   |

---

## 📐 Project Architecture

```
agritrek/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php          ← Public pages, Contact, Localization
│   │   │   ├── AdminController.php         ← Admin dashboard stats
│   │   │   ├── DashboardController.php     ← Role-based dashboard routing
│   │   │   ├── FarmerController.php        ← Farmer CRUD + email + custom validation
│   │   │   ├── LandController.php          ← Land CRUD
│   │   │   ├── BeneficiarySchemeController.php ← Scheme CRUD (Query Builder)
│   │   │   ├── DroneUploadController.php   ← File uploads + AI simulation
│   │   │   ├── DetectedObjectController.php← Object detection listing
│   │   │   ├── TrajectoryController.php    ← Clustering analysis
│   │   │   ├── ReportController.php        ← PDF/Excel reports
│   │   │   ├── NotificationController.php  ← Notifications
│   │   │   └── Api/                        ← REST API controllers
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php          ← Role-based access control
│   │   │   └── SetLocale.php              ← Language switching
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php, Farmer.php, Land.php
│   │   ├── BeneficiaryScheme.php, FarmerScheme.php
│   │   ├── DroneUpload.php, DetectedObject.php
│   │   ├── TrajectoryCluster.php, Notification.php
│   │   └── ...
│   ├── Mail/
│   │   ├── FarmerRegistered.php            ← Registration email
│   │   └── ApplicationStatusChanged.php   ← Status change email
│   └── Rules/
│       └── ValidAadhaar.php               ← Custom Aadhaar validation
├── database/
│   ├── migrations/                        ← 27 migrations
│   └── seeders/
│       └── DatabaseSeeder.php             ← Full sample data
├── resources/views/
│   ├── layouts/admin.blade.php, app.blade.php
│   ├── welcome.blade.php, about.blade.php, contact.blade.php
│   ├── dashboard/farmer.blade.php
│   ├── drone/index, create, show, objects, object-detail
│   ├── admin/dashboard, farmers/, schemes/, messages
│   ├── emails/farmer-registered, application-status
│   └── ...
├── routes/
│   ├── web.php                            ← All web routes
│   └── api.php                            ← REST API routes
└── lang/
    ├── en/app.php                         ← English strings
    └── hi/app.php                         ← Hindi strings
```

---

## 📚 Syllabus Topic Mapping

| Topic | Where Implemented |
|-------|-------------------|
| **Request Lifecycle** | All HTTP requests flow through middleware stack |
| **Routing** | `routes/web.php`, `routes/api.php` |
| **Route Parameters** | `{farmer}`, `{scheme}`, `{locale}`, `{drone}` |
| **Views** | All Blade templates in `resources/views/` |
| **Passing Data to Views** | `compact()` in all controllers, `HomeController::index()` passes `$stats` |
| **Shared View Data** | `admin.blade.php` passes `$unreadCount` globally |
| **Responses (Headers, Cookies, JSON)** | `DroneUploadController::apiIndex()`, `ApplicationStatusChanged` headers |
| **Redirections** | `redirect()->route()` with `->with()` flash messages everywhere |
| **Controllers** | 15+ controllers |
| **Controller Middleware** | `role:admin`, `auth`, `verified` on route groups |
| **Resource Controllers** | `Route::resource('farmers', ...)` etc. |
| **Blade Templates** | All views use Blade directives |
| **Template Inheritance** | `@extends('layouts.admin')`, `@section`, `@yield` |
| **Named Routes** | `->name()` on all routes, `route()` helper in views |
| **Route Groups** | Admin group, Operator group, Auth group |
| **Route Prefixing** | `->prefix('admin')`, `->prefix('operator')`, `->prefix('reports')` |
| **URL Generation** | `route()`, `url()`, `asset()` helpers throughout |
| **Request Data Retrieval** | `$request->validate()`, `$request->query()`, `$request->file()` |
| **Old Input** | `old('field_name')` on all form fields |
| **Uploaded Files** | `DroneUploadController::store()`, `FarmerController::store()` |
| **Cookies** | `Cookie::queue('locale', ...)` in `HomeController::setLanguage()` |
| **Sending Emails** | `FarmerRegistered`, `ApplicationStatusChanged` Mail classes |
| **Localization** | `lang/en/app.php`, `lang/hi/app.php`, `__('app.key')` |
| **Sessions** | `$request->session()->put('locale', ...)`, flash messages |
| **CSRF Protection** | `@csrf` on all POST forms |
| **Form Validation** | `$request->validate()` with rules in all store/update methods |
| **Validation Rules** | `required`, `email`, `numeric`, `file`, `unique`, `size`, `in`, etc. |
| **Custom Validation Rules** | `App\Rules\ValidAadhaar` (Verhoeff checksum) |
| **Repopulating Forms** | `old('field')` + `@error` directives on all forms |
| **Models** | 15 Eloquent models with relationships |
| **Migrations** | 27 migrations covering all tables |
| **Seeding** | `DatabaseSeeder` with 12 farmers, lands, drone data, clusters |
| **Query Builder CRUD** | `BeneficiarySchemeController::store()`, `HomeController::sendContact()` |
| **Eloquent ORM CRUD** | Full CRUD in Farmer, Land, Drone, Detection, Cluster modules |
| **MongoDB Integration** | `TrajectoryCluster` model (optional; uses MySQL by default, MongoDB-ready) |
| **REST APIs** | `routes/api.php` — GET/POST/PUT/DELETE for all resources |

---

## 🔌 REST API Endpoints

Base URL: `http://localhost:8000/api`

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/login` | Get Sanctum token |
| POST | `/logout` | Revoke token |
| GET/POST/PUT/DELETE | `/farmers` | Farmer CRUD |
| GET/POST/PUT/DELETE | `/lands` | Land CRUD |
| GET | `/schemes` | List schemes |
| POST | `/schemes/{id}/enroll` | Enroll in scheme |
| PUT | `/schemes/{id}/status` | Update status |
| GET | `/drone-uploads` | List drone uploads |
| GET | `/drone-uploads/{id}/objects` | Objects for upload |
| GET | `/detected-objects` | All detected objects |
| GET | `/trajectory-clusters` | All clusters |
| GET | `/applications` | All applications |
| GET | `/map/lands` | Map data |
| GET | `/map/clusters` | Cluster map data |
| GET | `/dashboard/stats` | Dashboard stats |

### Example API Call
```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@agritrek.com","password":"password"}'

# Get farmers (with token)
curl -X GET http://localhost:8000/api/farmers \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 🎨 Theme

- **Primary Color**: `#1a5c38` (Deep Green)
- **Dark**: `#0a2617`
- **Accent**: `#84cc16` (Lime)
- **Typography**: Inter + Outfit (Google Fonts)
- **Animations**: Alpine.js + CSS transitions
- **Charts**: Chart.js
- **Maps**: Leaflet.js
- **UI**: Tailwind CSS

---

*Built with ❤️ using Laravel 11 for academic excellence — AgriTrek 2024*
