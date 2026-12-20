# Template Data Project Portfolio

Gunakan template ini saat ingin menambah atau mengganti data project di [`database/seeders/PortfolioDataSeeder.php`](../database/seeders/PortfolioDataSeeder.php) maupun saat menginput lewat Admin Panel (`/post/projects/create`).

## Daftar Pilihan Master Data Saat Ini

- **Categories**: `Website`, `Mobile App`, `Design`, `Other`
- **Technologies**: `Laravel`, `PHP`, `JavaScript`, `TypeScript`, `Tailwind CSS`, `React`, `MySQL`, `Docker`, `Python`, `Git`, `Yolo`
- **Status**: `published` (tampil publik & API) | `draft` (disembunyikan, detail mengembalikan `404`)

## Aturan Validasi Upload Gambar

- **Thumbnail**: opsional, format `jpg/jpeg/png/webp`, maks `2 MB`, minimal `400 × 300 px`.
- **Galeri (`project_images`)**: maksimal `10` gambar total per project, format `jpg/jpeg/png/webp`, maks `4 MB`/file, minimal lebar `800 px`.

## Template Entry Markdown

Salin blok berikut untuk setiap project baru:

```markdown
### Project #[N]
- **name**: (wajib, unik, min 5 karakter, maks 200 karakter)
- **category**: Website | Mobile App | Design | Other
- **technologies**: [Laravel, PHP, Tailwind CSS] (pilih 1–4 dari daftar teknologi)
- **short_description**: (1–2 kalimat ringkas, maks 255 karakter)
- **description**: (wajib, min 10 karakter, deskripsi lengkap proyek)
- **role**: (field khusus domain — misal: Web Developer / UI Designer / Android Developer)
- **project_date**: YYYY-MM-DD (field khusus domain)
- **repository_url**: https://github.com/Nouv-UI/... (field khusus domain, opsional)
- **project_url**: https://... (field khusus domain, opsional)
- **status**: published | draft
- **is_featured**: true | false (maks 6 tampil di beranda)
```

## Contoh Entry Array untuk `PortfolioDataSeeder.php`

```php
[
    'name' => 'Nama Project Baru',
    'category' => 'Website',
    'status' => 'published',
    'is_featured' => false,
    'role' => 'Full-Stack Developer',
    'project_date' => '2026-12-20',
    'repository_url' => 'https://github.com/Nouv-UI/nama-repo',
    'project_url' => 'https://demo.example.com',
    'tech' => ['Laravel', 'MySQL', 'Tailwind CSS'],
    'short_description' => 'Ringkasan singkat satu kalimat mengenai tujuan dan fitur project.',
    'description' => 'Deskripsi lengkap mengenai masalah yang diselesaikan, fitur utama, dan teknologi yang dipakai.',
],
```

Setelah mengubah seeder, jalankan:

```bash
php artisan migrate:fresh --seed
```
