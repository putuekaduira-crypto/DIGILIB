<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

class BukuOtomatisSeeder extends Seeder
{
    public function run()
    {
        $dataBuku = [
            'Ekonomi & Bisnis' => [
                'Manajemen Pemasaran Modern', 'Dasar-Dasar Akuntansi', 'Ekonomi Mikro Lanjutan', 
                'Kewirausahaan Digital', 'Analisis Laporan Keuangan', 'Manajemen Sumber Daya Manusia',
                'Investasi Pasar Modal', 'Perilaku Konsumen', 'Etika Bisnis Indonesia', 'Strategi Bisnis Global'
            ],
            'Matematika & Statistik' => [
                'Kalkulus untuk Pemula', 'Statistika Terapan', 'Aljabar Linear Elementer', 
                'Probabilitas & Teori Peluang', 'Matematika Diskrit', 'Analisis Numerik',
                'Geometri Analitik', 'Metode Penelitian Kuantitatif', 'Data Science dengan Python', 'Matriks dan Vektor'
            ],
            'Teknologi Informasi' => [
                'Pemrograman Web Modern', 'Jaringan Komputer Dasar', 'Kecerdasan Buatan (AI)', 
                'Basis Data Relasional', 'Keamanan Siber Fundamental', 'Sistem Operasi Linux',
                'Cloud Computing & AWS', 'Rekayasa Perangkat Lunak', 'UI/UX Design Masterclass', 'Algoritma & Struktur Data'
            ],
            'Psikologi & Diri' => [
                'Psikologi Perkembangan', 'Mengenal Kepribadian Manusia', 'Psikologi Sosial', 
                'Terapi Kognitif Perilaku', 'Psikologi Pendidikan', 'Kesehatan Mental Remaja',
                'Seni Mendengarkan Aktif', 'Psikologi Positif', 'Memahami Empati', 'Psikologi Industri & Organisasi'
            ],
            'Sastra & Fiksi' => [
                'Laskar Pelangi', 'Bumi Manusia', 'Pulang', 'Perahu Kertas', 'Cantik Itu Luka', 
                'Rindu', 'Hujan', 'The Alchemist', 'Api Sejarah', 'Rumah Kaca'
            ],
            'Rekayasa Perangkat Lunak & IT' => [
                'Clean Code', 'Design Patterns', 'Software Architecture', 'Refactoring', 'Agile Development',
                'DevOps Handbook', 'Testing & QA', 'Microservices', 'Docker & Kubernetes', 'Git & Version Control'
            ],
            'Sains Terapan & Fisika' => [
                'Fisika Dasar', 'Mekanika Kuantum', 'Termodinamika', 'Astronomi Modern', 'Kimia Organik', 
                'Biologi Molekuler', 'Geologi Struktural', 'Fisika Nuklir', 'Ilmu Lingkungan', 'Material Science'
            ],
            'Sejarah & Sosial' => [
                'Sejarah Indonesia Modern', 'Sosiologi Pedesaan', 'Antropologi Budaya', 'Politik & Kebijakan Publik', 
                'Sejarah Dunia Kuno', 'Sosiologi Hukum', 'Geografi Manusia', 'Studi Gender & Masyarakat', 'Arkeologi', 'Sejarah Kebudayaan Islam'
            ]
        ];

        // Template Cerita 5 Bab
        $templateCerita = "Bab 1: Pendahuluan\n\nBuku ini membahas secara mendalam mengenai topik utama yang sangat relevan dengan perkembangan zaman saat ini. Pembaca akan diajak untuk memahami konsep dasar dan sejarah perkembangan topik ini secara komprehensif.\n\nBab 2: Teori dan Konsep Dasar\n\nPada bab ini, penulis menguraikan berbagai teori fundamental yang menjadi landasan utama. Setiap teori dijelaskan dengan bahasa yang mudah dipahami, disertai dengan contoh-contoh nyata yang terjadi di lapangan agar pembaca dapat langsung mengaplikasikannya.\n\nBab 3: Metodologi dan Praktik\n\nBab ketiga berfokus pada penerapan praktis. Pembaca akan dibimbing langkah demi langkah dalam melakukan analisis, mulai dari pengumpulan data, pengolahan, hingga penarikan kesimpulan yang valid dan dapat dipertanggungjawabkan.\n\nBab 4: Studi Kasus dan Analisis\n\nUntuk memperdalam pemahaman, bab ini menyajikan berbagai studi kasus menarik dari dalam dan luar negeri. Pembaca diajak untuk membedah setiap kasus untuk menemukan solusi terbaik dari permasalahan yang ada.\n\nBab 5: Kesimpulan dan Masa Depan\n\nDi bab terakhir, penulis merangkum seluruh pembahasan dan memberikan pandangan mengenai tren di masa depan. Buku ini ditutup dengan pesan inspiratif agar pembaca terus belajar dan berinovasi.";

        $categories = Category::all();

        foreach ($categories as $kategori) {
            $judulList = $dataBuku[$kategori->name] ?? [
                "Pengantar {$kategori->name}", "Buku Ajar {$kategori->name}", "Konsep Dasar {$kategori->name}",
                "Praktik {$kategori->name}", "Kajian {$kategori->name}", "Teori {$kategori->name} Lanjutan",
                "Studi Kasus {$kategori->name}", "Metodologi {$kategori->name}", "Panduan {$kategori->name}", "Esai {$kategori->name}"
            ];

            foreach ($judulList as $index => $judul) {
                Book::create([
                    'title' => $judul,
                    'slug' => Str::slug($judul . '-' . $kategori->id . '-' . $index),
                    'category_id' => $kategori->id,
                    'author' => 'Penulis Ahli ' . ($index + 1),
                    'publisher' => 'Penerbit Cerdas',
                    'year' => rand(2015, 2024),
                    'isbn' => '978-' . rand(1000, 9999) . '-' . rand(100, 999),
                    'description' => 'Buku referensi lengkap tentang ' . $judul . ' yang membahas konsep dasar hingga tingkat lanjut secara komprehensif.',
                    'format' => 'PDF',
                    'file_size' => rand(1, 5) . '.' . rand(1, 9) . ' MB',
                    'content' => str_replace('topik utama', $judul, $templateCerita) // Isi cerita 5 bab
                ]);
            }
        }

        $this->command->info('Mantap! Semua kategori berhasil diisi dengan 10 buku dan cerita 5 Bab masing-masing.');
    }
}
