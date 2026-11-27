<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $dataBuku = [
            'Sastra & Fiksi' => [
                'Laskar Pelangi - Andrea Hirata', 'Bumi Manusia - Pramoedya Ananta Toer', 
                'Perahu Kertas - Dee Lestari', 'Cantik Itu Luka - Eka Kurniawan', 'Ronggeng Dukuh Paruk - Ahmad Tohari'
            ],
            'Ekonomi & Bisnis' => [
                'Rich Dad Poor Dad - Robert T. Kiyosaki', 'The Lean Startup - Eric Ries', 
                'Pengantar Ilmu Ekonomi - Sadono Sukirno', 'Manajemen Pemasaran - Philip Kotler', 'Zero to One - Peter Thiel'
            ],
            'Teknologi Informasi' => [
                'Clean Code - Robert C. Martin', 'Pemrograman Web dengan PHP & MySQL - Abdul Kadir', 
                'Kecerdasan Buatan - Suyanto', 'Basis Data Relasional - Fathansyah', 'Algoritma dan Pemrograman - Rinaldi Munir'
            ],
            'Matematika & Statistik' => [
                'Kalkulus Jilid 1 - Purcell', 'Statistika Dasar - Sugiyono', 
                'Aljabar Linear Elementer - Howard Anton', 'Matematika Diskrit - Kenneth H. Rosen', 'Metode Penelitian Kuantitatif - Prof. Dr. Sugiyono'
            ],
            'Psikologi & Diri' => [
                'Psikologi Umum - Prof. Dr. Bimo Walgito', 'Atomic Habits - James Clear', 
                'The Psychology of Money - Morgan Housel', 'Mindset - Carol S. Dweck', 'Seni Bersikap Bodo Amat - Mark Manson'
            ],
            'Sains Terapan & Fisika' => [
                'Fisika Dasar Jilid 1 - Halliday & Resnick', 'A Brief History of Time - Stephen Hawking', 
                'Kimia Dasar - Raymond Chang', 'Biologi Dasar - Campbell', 'Kosmos - Carl Sagan'
            ],
            'Sejarah & Sosial' => [
                'Sejarah Indonesia Modern - M.C. Ricklefs', 'Sapiens - Yuval Noah Harari', 
                'Guns, Germs, and Steel - Jared Diamond', 'Pengantar Sosiologi - Soerjono Soekanto', 'Negeri 5 Menara - Ahmad Fuadi'
            ],
            'Rekayasa Perangkat Lunak & IT' => [
                'Design Patterns - Erich Gamma', 'Refactoring - Martin Fowler', 
                'The Pragmatic Programmer - Andrew Hunt', 'Software Architecture - Mark Richards', 'Head First Java - Kathy Sierra'
            ],
            'Umum' => [
                'Kamus Besar Bahasa Indonesia', 'Buku Pintar Ensiklopedia', 
                'Atlas Dunia Modern', 'Panduan Menulis Kreatif', 'Kumpulan Puisi Chairil Anwar'
            ]
        ];

        $templateCerita = "Bab 1: Pendahuluan\n\nBuku ini merupakan salah satu karya paling berpengaruh dan sering dijadikan rujukan utama di perpustakaan. Pembaca akan diajak untuk memahami konteks dasar dan sejarah penting dari topik yang dibahas, sehingga memiliki fondasi pemahaman yang kuat sebelum melangkah ke bab selanjutnya.\n\nBab 2: Teori dan Konsep Dasar\n\nPada bab ini, penulis menguraikan berbagai teori fundamental yang menjadi landasan utama. Setiap teori dijelaskan dengan bahasa yang mudah dipahami, disertai dengan contoh-contoh nyata yang terjadi di lapangan agar pembaca dapat langsung mengaplikasikannya dalam kehidupan sehari-hari maupun dalam dunia akademis.\n\nBab 3: Metodologi dan Praktik\n\nBab ketiga berfokus pada penerapan praktis. Pembaca akan dibimbing langkah demi langkah dalam melakukan analisis, mulai dari pengumpulan data, pengolahan, hingga penarikan kesimpulan yang valid dan dapat dipertanggungjawabkan.\n\nBab 4: Studi Kasus dan Analisis\n\nUntuk memperdalam pemahaman, bab ini menyajikan berbagai studi kasus menarik. Pembaca diajak untuk membedah setiap kasus untuk menemukan solusi terbaik dari permasalahan yang ada.\n\nBab 5: Kesimpulan dan Masa Depan\n\nDi bab terakhir, penulis merangkum seluruh pembahasan dan memberikan pandangan mengenai tren di masa depan. Buku ini ditutup dengan pesan inspiratif agar pembaca terus belajar dan berinovasi.";

        $categories = Category::all();
        $globalImageIndex = 1;

        foreach ($categories as $kategori) {
            $judulList = $dataBuku[$kategori->name] ?? [
                "Buku Referensi {$kategori->name} 1", "Buku Referensi {$kategori->name} 2", 
                "Pengantar Ilmu {$kategori->name}", "Studi Lanjut {$kategori->name}", "Praktik Terbaik {$kategori->name}"
            ];

            foreach ($judulList as $index => $judul) {
                $parts = explode(' - ', $judul);
                $judulBuku = trim($parts[0]);
                $penulis = isset($parts[1]) ? trim($parts[1]) : 'Dr. ' . $kategori->name . ' Expert';

                // Cek agar tidak dobel jika migration dijalankan 2x
                if (!Book::where('title', $judulBuku)->exists()) {
                    Book::create([
                        'title' => $judulBuku,
                        'slug' => Str::slug($judulBuku . '-' . $kategori->id . '-' . $index),
                        'category_id' => $kategori->id,
                        'author' => $penulis,
                        'publisher' => 'Penerbit Erlangga',
                        'year' => rand(2010, 2024),
                        'isbn' => '978-' . rand(1000, 9999) . '-' . rand(100, 999),
                        'description' => 'Buku berjudul ' . $judulBuku . ' ini adalah salah satu koleksi unggulan perpustakaan.',
                        'format' => 'PDF',
                        'file_size' => rand(2, 8) . '.' . rand(1, 9) . ' MB',
                        'cover_image' => 'covers/buku-' . $globalImageIndex . '.jpg',
                        'content' => str_replace('topik yang dibahas', $judulBuku, $templateCerita)
                    ]);
                }
                $globalImageIndex++;
            }
        }
    }

    public function down(): void
    {
        // Biarkan kosong
    }
};
