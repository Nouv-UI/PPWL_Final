# NouV Portfolio — Proyek UAS Praktikum Pemrograman Web Lanjut

Aplikasi website **Personal Portfolio** berbasis **Laravel 12** yang mengintegrasikan seluruh materi dan latihan **Pertemuan 4 s.d. Pertemuan 14** dalam satu proyek utuh, minimalis, dan mudah dibedah.

- **Nama**: Muhammad Naufal Fitriarto (`NouV`)
- **NIM**: `25/567748/SV/27252`
- **Program Studi**: D4 Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi UGM
- **Email**: `muhammadnaufalfitriarto@mail.ugm.ac.id`
- **GitHub**: https://github.com/Nouv-UI
- **LinkedIn**: https://www.linkedin.com/in/naufalfitriarto/

## Video UAS

- Link video: `<isi-setelah-upload-video>`

---

## Fitur Terintegrasi (Pertemuan 4 – 14)

- **Blade Layout, Partials & Vite (P4)**: Layout publik (`layouts/app.blade.php`), admin (`layouts/admin.blade.php`), partials (`navbar`, `footer`, `flash`), named routes, dan asset bundling `@vite`.
- **CRUD & Eloquent ORM (P5–P7)**: CRUD `Project` dengan Route Model Binding, `@method('PUT')`/`@method('DELETE')`, validasi panjang minimum, flash messages, konfirmasi hapus JS, `SoftDeletes` + halaman **Trash** (`restore` & `forceDelete`), dan local query scopes (`scopePublished`, `scopeSearch`).
- **Seeder & Pagination (P8)**: Seeder profil, **4 categories**, **11 technologies**, **8 skills**, **1 education**, **22 projects** (20 `published` + 2 `draft`, 6 `is_featured`), thumbnail & galeri PNG otomatis `1200×800 px` via PHP GD, serta pagination Tailwind dengan info halaman & penomoran baris berlanjut.
- **Authentication & Role Middleware (P9)**: Laravel Breeze (Blade), rute `/register` publik dinonaktifkan, kolom `role` pada `users`, middleware `EnsureAdmin` (alias `admin` di `bootstrap/app.php`), proteksi grup `/post/*` dengan `['auth', 'admin']`, dan halaman `/post/profile-saya`.
- **Dashboard Admin, Upload & Gallery (P10)**: `DashboardController` + anonymous component `<x-stat-card>`, upload thumbnail (`public` disk, validasi dimensi min `400×300 px`, auto-hapus file lama saat update), multi-upload galeri (`project_images`, maks 10 gambar/project, min lebar `800 px`, edit caption, hapus satuan), serta CRUD `Categories`, `Technologies`, `Skills`, dan `Educations`.
- **Search, Filter, Sorting & Slug Routing (P11)**: Pivot many-to-many `project_technology`, URL detail `/projects/{project:slug}`, eager loading `with(['category', 'technologies'])`, grouped closure search, filter `category` & `technology` (`whereHas`), sorting (`terbaru`, `terlama`, `az`, `tanggal`), `paginate(9)->withQueryString()`, tombol Reset, serta search & status filter di admin.
- **REST API, Rate Limiting & Contact (P12)**: `routes/api.php` (Sanctum scaffold), forced JSON exception rendering untuk `/api/*`, `ProjectResource` (menyembunyikan field internal), `CategoryResource` & `TechnologyResource` (`withCount`), named rate limiters (`portfolio-api`: `60/menit`, `contact`: `3/menit` → `HTTP 429`), form publik `/contact`, admin inbox `/post/contacts`, dan kartu statistik pesan.
- **Cache & Queue (P13)**: `Cache::remember()` untuk data publik (`portfolio.profile`, `portfolio.featured`, `portfolio.skills`, `portfolio.categories`, `portfolio.technologies`, `portfolio.educations`) dengan `Cache::forget()` eksplisit di controller admin (tanpa meng-cache hasil filter dinamis), `QUEUE_CONNECTION=database` + job `SendContactNotification` (`$tries = 2`, `failed()` logging), serta widget monitor Cache & Queue di Dashboard Admin.
- **Testing & Docker Compose (P14)**: Konfigurasi PHPUnit SQLite `:memory:`, 7 factories, **38 test lulus (147 assertions)** termasuk 15 Feature Tests inti, multi-stage `Dockerfile` (`node:22-alpine` + `php:8.4-apache`), `docker-compose.yml` (`app`, `queue`, `db` MariaDB 11.4), serta dokumentasi lengkap.

### Field Khusus Domain (`projects`)

- `role` — peran pengerjaan proyek (misal `Web Developer`, `UI/UX Designer`)
- `project_date` — tanggal proyek (`YYYY-MM-DD`)
- `repository_url` — tautan repository GitHub proyek
- `project_url` — tautan live demo proyek

---

## Entity Relationship Diagram (ERD)

Diagram lengkap juga tersedia di [`docs/erd.md`](docs/erd.md), dan template pengisian data project tersedia di [`docs/project-data-template.md`](docs/project-data-template.md).

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string role "admin | user"
    }
    PROFILES {
        bigint id PK
        string name
        string display_name
        string nim
        string headline
    }
    CATEGORIES {
        bigint id PK
        string name UK
        string slug UK
    }
    TECHNOLOGIES {
        bigint id PK
        string name UK
        string slug UK
    }
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string name UK
        string slug UK
        string role
        enum status "draft | published"
        date project_date
        boolean is_featured
        string project_url
        string repository_url
        string thumbnail
        timestamp deleted_at
    }
    PROJECT_TECHNOLOGY {
        bigint project_id PK,FK
        bigint technology_id PK,FK
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    SKILLS {
        bigint id PK
        string name UK
        string category
        string level
    }
    EDUCATIONS {
        bigint id PK
        string institution
        string degree
        string period
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }

    CATEGORIES ||--o{ PROJECTS : "has many"
    PROJECTS ||--o{ PROJECT_IMAGES : "has many"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "belongs to many"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "belongs to many"
```

---

## Cara Instalasi Lokal (XAMPP MySQL)

1. Nyalakan **MySQL** di XAMPP Control Panel lalu buat database bernama **`portofolio`** (`utf8mb4_unicode_ci`).
2. Clone repository dan masuk ke folder proyek:
   ```bash
   git clone https://github.com/Nouv-UI/PPWL_Final.git
   cd PPWL_Final
   ```
3. Install dependensi PHP & Node:
   ```bash
   composer install
   npm install
   ```
4. Salin `.env.example` ke `.env` dan sesuaikan koneksi database MySQL:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan nilai di `.env`:
   - `DB_CONNECTION=mysql`
   - `DB_DATABASE=portofolio`
   - `CACHE_STORE=database`
   - `QUEUE_CONNECTION=database`
   - `SESSION_DRIVER=database`
5. Jalankan migrasi, seeder, symlink storage, dan build asset:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   ```
6. Siapkan **3 terminal** saat menjalankan / merekam demo:
   - Terminal 1: `php artisan serve`
   - Terminal 2: `php artisan queue:work`
   - Terminal 3: perintah Git / Artisan / PHPUnit / Docker

### Akun Contoh (Seeder)

| Role | Email | Password | Akses |
|---|---|---|---|
| **Admin** | `admin@example.com` | `password123` | Akses penuh `/post/*` |
| **User** | `user@example.com` | `password` | Non-admin (`HTTP 403` saat membuka `/post/*`) |

---

## Daftar Endpoint REST API

Seluruh endpoint berada di bawah rate limiter **`throttle:portfolio-api` (`60 request / menit` per IP)** dan mengembalikan JSON (`shouldRenderJsonWhen`).

| Method | Endpoint | Query Parameters | Keterangan |
|---|---|---|---|
| `GET` | `/api/projects` | `search`, `category` (slug), `technology` (slug), `page` | Daftar project `published` (paginated 9/halaman + `withQueryString`) |
| `GET` | `/api/projects/{slug}` | — | Detail satu project `published` beserta `description` & `gallery` (`404` JSON jika tidak ada / `draft`) |
| `GET` | `/api/categories` | — | Daftar kategori + `projects_count` (published) |
| `GET` | `/api/technologies` | — | Daftar teknologi + `projects_count` (published) |

Rate limiter tambahan: **`POST /contact`** dilindungi `throttle:contact` (**`3 request / menit` per IP** → request ke-4 mengembalikan `HTTP 429`).

Field yang sengaja **tidak dikirim** oleh `ProjectResource`: `id`, `category_id`, `status`, `deleted_at`, `created_at`, dan `updated_at` untuk menjaga kebersihan payload dan menghindari eksposur ID/struktur internal.

---

## Panduan Deployment Docker Compose (Lokal)

Stack Docker terdiri dari 3 container: **`app`** (`php:8.4-apache` + Vite assets build), **`queue`** (`php artisan queue:work`), dan **`db`** (`mariadb:11.4` dengan healthcheck).

1. Buat `.env.docker` dari template dan isi `APP_KEY`:
   ```bash
   cp .env.docker.example .env.docker
   php artisan key:generate --show
   ```
   Tempel hasil `base64:...` ke `APP_KEY` di `.env.docker` dan ganti password database.
2. Bangun dan jalankan container:
   ```bash
   docker compose --env-file .env.docker up -d --build
   docker compose ps
   ```
3. Jalankan migrasi, seeder, dan optimasi cache Laravel:
   ```bash
   docker compose exec -u www-data app php artisan migrate --force
   docker compose exec -u www-data app php artisan db:seed --force
   docker compose exec -u www-data app php artisan optimize
   ```
4. Buka `http://localhost:8080` di browser.

### Checklist Verifikasi Production

1. Beranda mengembalikan `HTTP 200`, data dan CSS tampil normal.
2. Thumbnail dan galeri tampil dari symlink `storage:link`.
3. Login `/login` dan akses `/post/dashboard` serta CRUD project berjalan.
4. Search & filter `/projects?search=...` bekerja dan query string bertahan di halaman 2.
5. `GET /api/projects` mengembalikan JSON terstruktur + header `X-RateLimit-*`.
6. Submit form `/contact` 4 kali dalam 1 menit memunculkan `HTTP 429`.
7. `storage/logs/laravel.log` mencatat job `SendContactNotification` dari container `queue`.
8. URL tidak dikenal mengembalikan halaman `404` tanpa stack trace (`APP_DEBUG=false`).
9. Mengakses `/.env` mengembalikan `404`.
10. Tidak ada error baru `production.ERROR` di `storage/logs/laravel.log`.

---

## Pengujian Otomatis (PHPUnit)

Konfigurasi `phpunit.xml` memakai SQLite `:memory:`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, dan `SESSION_DRIVER=array`:

```bash
php artisan test
```

Suite mencakup **38 tests (147 assertions)**:
- `tests/Feature/PortfolioPageTest.php` — beranda, filter `published`/`draft`, search+category+technology, detail slug & `404`.
- `tests/Feature/AdminAccessTest.php` — redirect guest, login valid/gagal, non-admin `403`, admin `200`.
- `tests/Feature/ProjectCrudAndUploadTest.php` — upload thumbnail, pivot `project_technology`, penolakan PDF, hapus thumbnail lama.
- `tests/Feature/ContactFormAndQueueTest.php` — simpan kontak + dispatch `SendContactNotification` (`Queue::fake()`), validasi gagal.
- `tests/Feature/ApiAndRateLimitTest.php` — REST API JSON, `404` JSON, rate limit `429` pada `/contact`, verifikasi `DatabaseSeeder` (≥ 20 project).

---

## Pemetaan 14 Bank Soal Personal

| # | Topik | Lokasi File & Kode |
|---|---|---|
| 1 | Relasi Project ↔ Technology & pivot | `app/Models/Project.php` (`technologies()`), `database/migrations/*_create_project_technology_table.php`, `ProjectController@store/update` (`sync()`) |
| 2 | Eager loading & N+1 | `app/Http/Controllers/PortfolioController.php` (`Project::with(['category', 'technologies'])`) |
| 3 | Validasi upload thumbnail | `app/Http/Controllers/ProjectController.php` (`image\|mimes:jpg,jpeg,png,webp\|max:2048\|dimensions:min_width=400,min_height=300`) |
| 4 | Hapus file lama saat ganti thumbnail | `app/Http/Controllers/ProjectController.php@update` (`Storage::disk('public')->delete($project->thumbnail)`) |
| 5 | `withQueryString()` pagination | `app/Http/Controllers/PortfolioController.php@projects` (`->paginate(9)->withQueryString()`) |
| 6 | Gabung search + filter + sort | `app/Http/Controllers/PortfolioController.php@projects` (nested closure `$q->where(fn ($w) => ...)`) |
| 7 | API Resource & field yang disembunyikan | `app/Http/Resources/ProjectResource.php` |
| 8 | Konfigurasi rate limit API & contact | `app/Providers/AppServiceProvider.php@boot`, `routes/api.php`, `routes/web.php` |
| 9 | Cache key & semua `Cache::forget` | `PortfolioController`, `Project/Category/Technology/Skill/EducationController` |
| 10 | Alasan notifikasi kontak via Job | `app/Http/Controllers/ContactController.php@store`, `app/Jobs/SendContactNotification.php` |
| 11 | `$fillable` vs `$guarded = []` | `app/Models/Project.php` (`protected $fillable = [...]`) |
| 12 | Proteksi route `/post/*` | `routes/web.php` (`middleware(['auth', 'admin'])`), `app/Http/Middleware/EnsureAdmin.php`, `bootstrap/app.php` |
| 13 | Feature Test | `tests/Feature/ContactFormAndQueueTest.php` / `tests/Feature/AdminAccessTest.php` |
| 14 | Peran `app`, `queue`, `db` di Docker | `docker-compose.yml` |

---

## Struktur Branch Git

Proyek dikembangkan bertahap per pertemuan dengan 2–3 commit progresif di setiap branch lalu di-merge (`--no-ff`) ke `main`:

- `main` — hasil integrasi akhir (seluruh fitur P4–P14)
- `pertemuan4` — Routing, View, Blade Layout, Partials & Vite
- `pertemuan5` — Model, Migration & Controller (Read/Create)
- `pertemuan6` — Complete CRUD (Edit, Update, Delete, Flash, Validasi, Confirm)
- `pertemuan7` — Eloquent ORM (Soft Deletes, Status, Local Scopes, Trash)
- `pertemuan8` — Master Data Models, Seeders (22 Projects) & Pagination
- `pertemuan9` — Laravel Breeze Auth, Role, `EnsureAdmin`, Disable Register
- `pertemuan10` — Dashboard Stat Cards, Thumbnail Upload, Gallery & Master CRUD
- `pertemuan11` — Slug Routing, Pivot Many-to-Many, Search, Filter & Sorting
- `pertemuan12` — REST API Resources, Rate Limiting & Contact Form Inbox
- `pertemuan13` — Cache (`remember`/`forget`), Database Queue, Failed Job & Monitor Widgets
- `pertemuan14` — Factories, Feature Tests, Docker Compose, README & ERD
