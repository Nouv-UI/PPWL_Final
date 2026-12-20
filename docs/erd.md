# Entity Relationship Diagram (ERD) — NouV Portfolio

Diagram berikut menggambarkan seluruh tabel domain pada proyek **NouV Portfolio (Laravel 12)**.

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | user"
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    PROFILES {
        bigint id PK
        string name
        string display_name
        string nim
        string headline
        text bio
        string email
        string github_url
        string linkedin_url
        string avatar
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name UK
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    TECHNOLOGIES {
        bigint id PK
        string name UK
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        bigint category_id FK "nullable, restrictOnDelete"
        string name UK
        string slug UK "nullable"
        string short_description
        text description
        string role "field khusus domain"
        enum status "draft | published"
        date project_date "field khusus domain"
        boolean is_featured
        string project_url "field khusus domain"
        string repository_url "field khusus domain"
        string thumbnail
        timestamp deleted_at "soft deletes"
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_TECHNOLOGY {
        bigint project_id PK,FK "cascadeOnDelete"
        bigint technology_id PK,FK "cascadeOnDelete"
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK "cascadeOnDelete"
        string image
        string caption
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    SKILLS {
        bigint id PK
        string name UK
        string category
        string level "Beginner | Intermediate | Advanced"
        timestamp created_at
        timestamp updated_at
    }

    EDUCATIONS {
        bigint id PK
        string institution
        string degree
        string period
        text description
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES ||--o{ PROJECTS : "has many"
    PROJECTS ||--o{ PROJECT_IMAGES : "has many"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "belongs to many"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "belongs to many"
```

## Tabel Sistem Bawaan Laravel 12

Selain 10 tabel domain di atas, migrasi standar juga membuat:
- `sessions` — penyimpanan session autentikasi
- `password_reset_tokens` — token reset password (Laravel Breeze)
- `cache` & `cache_locks` — penyimpanan `CACHE_STORE=database`
- `jobs`, `job_batches`, `failed_jobs` — antrean `QUEUE_CONNECTION=database`
- `personal_access_tokens` — scaffolding Sanctum dari `php artisan install:api`
