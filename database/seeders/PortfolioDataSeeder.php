<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Education;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioDataSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(
            ['email' => 'muhammadnaufalfitriarto@mail.ugm.ac.id'],
            [
                'name' => 'Muhammad Naufal Fitriarto',
                'display_name' => 'NouV',
                'nim' => '25/567748/SV/27252',
                'headline' => 'Web Developer & UI Enthusiast',
                'bio' => 'Software Engineering Technology student at Sekolah Vokasi UGM focused on building web applications with a user-centered approach and close attention to craft, because every detail matters.',
                'github_url' => 'https://github.com/Nouv-UI',
                'linkedin_url' => 'https://www.linkedin.com/in/naufalfitriarto/',
            ]
        );

        $categories = collect(['Website', 'Mobile App', 'Design', 'Other'])
            ->mapWithKeys(function (string $name) {
                $cat = Category::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                );

                return [$name => $cat->id];
            });

        $techNames = [
            'Laravel', 'PHP', 'JavaScript', 'TypeScript', 'Tailwind CSS',
            'React', 'MySQL', 'Docker', 'Python', 'Git', 'Yolo',
        ];
        foreach ($techNames as $name) {
            Technology::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $skills = [
            ['name' => 'Frontend', 'category' => 'Frontend', 'level' => 'Beginner'],
            ['name' => 'Mobile', 'category' => 'Mobile App', 'level' => 'Beginner'],
            ['name' => 'Backend', 'category' => 'Backend', 'level' => 'Beginner'],
            ['name' => 'Copywriting', 'category' => 'Other', 'level' => 'Beginner'],
            ['name' => 'UX Research', 'category' => 'Other', 'level' => 'Intermediate'],
            ['name' => 'UI Design', 'category' => 'Design', 'level' => 'Intermediate'],
            ['name' => 'Photography', 'category' => 'Other', 'level' => 'Intermediate'],
            ['name' => 'Prototyping', 'category' => 'Design', 'level' => 'Advanced'],
        ];
        foreach ($skills as $skill) {
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }

        Education::updateOrCreate(
            ['institution' => 'Universitas Gadjah Mada'],
            [
                'degree' => 'Teknologi Rekayasa Perangkat Lunak / Software Engineer',
                'period' => '2025 - Sekarang',
                'description' => 'Mahasiswa D4 Teknologi Rekayasa Perangkat Lunak Sekolah Vokasi UGM dengan fokus pada pengembangan aplikasi web, rekayasa perangkat lunak, dan desain antarmuka pengguna.',
                'sort_order' => 1,
            ]
        );

        $projects = [
            ['name' => 'Jajan Pasar An-Nahl', 'category' => 'Website', 'status' => 'published', 'description' => 'Website katalog dan pemesanan jajan pasar tradisional An-Nahl dengan sistem autentikasi, navbar dinamis, serta manajemen konten produk berbasis PHP dan MySQL.'],
            ['name' => 'Personal Web Portfolio', 'category' => 'Website', 'status' => 'published', 'description' => 'Website portofolio pribadi NouV untuk menampilkan karya desain, UI/UX, copywriting, dan proyek web development dalam satu halaman responsif.'],
            ['name' => 'Vehicle Identifier', 'category' => 'Other', 'status' => 'published', 'description' => 'Sistem deteksi dan identifikasi kendaraan berbasis Python dan YOLO lengkap dengan deteksi warna dominan serta visualisasi statistik menggunakan bar dan pie chart.'],
            ['name' => 'Website Penjualan Produk Madu', 'category' => 'Design', 'status' => 'published', 'description' => 'Perancangan antarmuka e-commerce produk madu lokal dengan pendekatan UI/UX yang bersih, fokus pada kemudahan navigasi katalog dan alur pembelian pengguna.'],
            ['name' => 'Poster Promosi Sushi Restaurant', 'category' => 'Design', 'status' => 'published', 'description' => 'Karya desain grafis materi promosi restoran sushi yang menekankan hierarki tipografi, kontras visual, dan identitas merek yang kuat.'],
            ['name' => 'Lokasiku - Location & Geocoder App', 'category' => 'Mobile App', 'status' => 'published', 'description' => 'Aplikasi Android Kotlin untuk membaca lokasi terakhir dan pembaruan lokasi real-time menggunakan FusedLocationProvider serta konversi koordinat ke alamat lewat Geocoder.'],
            ['name' => 'CodingCamp RevoU Web Mini Project', 'category' => 'Website', 'status' => 'published', 'description' => 'Mini project pengembangan web interaktif dari program CodingCamp RevoU menggunakan HTML, CSS, dan JavaScript dengan fokus pada interaksi antarmuka yang responsif.'],
            ['name' => 'Simple Landing Page', 'category' => 'Website', 'status' => 'published', 'description' => 'Halaman landing page sederhana yang dirancang untuk melatih struktur layout semantik, tipografi, dan tata letak responsif pada berbagai ukuran layar.'],
            ['name' => 'UAS Pemrograman Web 1 Catalog', 'category' => 'Website', 'status' => 'published', 'description' => 'Proyek akhir mata kuliah Pemrograman Web 1 berupa aplikasi web dinamis berbasis PHP dan MySQL dengan fitur CRUD dan pengelolaan data terstruktur.'],
            ['name' => 'Google Books Explorer App', 'category' => 'Mobile App', 'status' => 'published', 'description' => 'Aplikasi mobile untuk mencari dan menampilkan informasi daftar buku dari Google Books API dengan antarmuka ringkas dan navigasi detail buku.'],
            ['name' => 'Notes App Mobile', 'category' => 'Mobile App', 'status' => 'published', 'description' => 'Aplikasi pencatatan harian pada perangkat Android untuk menambah, membaca, memperbarui, dan menghapus catatan secara praktis.'],
            ['name' => 'Disaster Alert Mobile App', 'category' => 'Mobile App', 'status' => 'published', 'description' => 'Aplikasi mobile informasi kebencanaan yang menampilkan daftar kejadian, kategori risiko, dan detail informasi tanggap darurat.'],
            ['name' => 'MyShop E-Commerce Mobile App', 'category' => 'Mobile App', 'status' => 'published', 'description' => 'Prototipe aplikasi mobile toko online dengan alur katalog produk, navigasi antar layar, dan tampilan ringkasan keranjang belanja.'],
            ['name' => 'Typst Report Template Web2', 'category' => 'Other', 'status' => 'published', 'description' => 'Template laporan praktikum otomatis berbasis Typst untuk dokumentasi tugas Web Lanjut lengkap dengan metadata dinamis, daftar isi, dan toggle gambar.'],
            ['name' => 'Biography: Perjalanan Tanpa Peta', 'category' => 'Other', 'status' => 'published', 'description' => 'Penerapan teknik copywriting dan narrative writing dalam sebuah tulisan biografi reflektif berjudul Perjalanan Tanpa Peta.'],
            ['name' => 'Campus Event Ticketing Web', 'category' => 'Website', 'status' => 'published', 'description' => 'Aplikasi web simulasi manajemen tiket event kampus dengan fitur pencarian jadwal, filter kategori acara, dan halaman detail peserta berbasis Laravel.'],
            ['name' => 'Design System NouV UI Kit', 'category' => 'Design', 'status' => 'published', 'description' => 'Kumpulan komponen UI reusable, skala tipografi, token warna, dan pola navigasi yang disusun untuk mempercepat prototyping antarmuka web modern.'],
            ['name' => 'REST API Inventory Service', 'category' => 'Website', 'status' => 'published', 'description' => 'Layanan RESTful API menggunakan Laravel dan Docker untuk manajemen stok produk UMKM dengan rate limiting, validasi JSON, dan API Resources.'],
            ['name' => 'Habit Tracker Mobile Concept', 'category' => 'Mobile App', 'status' => 'published', 'description' => 'Konsep aplikasi pelacak kebiasaan harian dengan visualisasi progres mingguan, pengingat sederhana, dan mode fokus minimalis.'],
            ['name' => 'UX Case Study: Kantin Vokasi', 'category' => 'Design', 'status' => 'published', 'description' => 'Studi kasus riset UX pemesanan makanan di kantin kampus mencakup wawancara pengguna, user journey map, wireframe, dan pengujian prototype interaktif.'],
            ['name' => 'Markdown Notes CLI Helper', 'category' => 'Other', 'status' => 'draft', 'description' => 'Draft utilitas kecil berbasis Python untuk merapikan frontmatter catatan kuliah Markdown dan mengekspor daftar materi ke format ringkas.'],
            ['name' => 'Personal Finance Dashboard v2', 'category' => 'Website', 'status' => 'draft', 'description' => 'Draft aplikasi pencatatan keuangan pribadi berbasis React, TypeScript, dan Laravel API yang masih dalam tahap perancangan arsitektur database.'],
        ];

        foreach ($projects as $item) {
            Project::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categories[$item['category']] ?? null,
                    'description' => $item['description'],
                    'status' => $item['status'],
                ]
            );
        }
    }
}
