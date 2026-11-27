<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

class BukuPerpustakaanSeeder extends Seeder
{
    public function run()
    {
        $dataBuku = [
            'Sastra & Fiksi' => [
                'Laskar Pelangi - Andrea Hirata', 
                'Bumi Manusia - Pramoedya Ananta Toer', 
                'Perahu Kertas - Dee Lestari', 
                'Pulang - Leila S. Chudori', 
                'Cantik Itu Luka - Eka Kurniawan', 
                'Ronggeng Dukuh Paruk - Ahmad Tohari', 
                'Koala Kumal - Raditya Dika', 
                'Percy Jackson: Pencuri Petir - Rick Riordan', 
                'The Hobbit - J.R.R. Tolkien', 
                'Romeo and Juliet - William Shakespeare'
            ],
            'Ekonomi & Bisnis' => [
                'Rich Dad Poor Dad - Robert T. Kiyosaki', 
                'The Lean Startup - Eric Ries', 
                'Pengantar Ilmu Ekonomi - Sadono Sukirno', 
                'Manajemen Pemasaran - Philip Kotler', 
                'Dasar-Dasar Akuntansi - Al. Haryono Jusup', 
                'Zero to One - Peter Thiel', 
                'Thinking, Fast and Slow - Daniel Kahneman', 
                'Good to Great - Jim Collins', 
                'Kewirausahaan: Teori dan Praktik - Suryana', 
                'Manajemen Keuangan - Brigham & Houston'
            ],
            'Teknologi Informasi' => [
                'Clean Code - Robert C. Martin', 
                'Pemrograman Web dengan PHP & MySQL - Abdul Kadir', 
                'Kecerdasan Buatan: Konsep dan Penerapan - Suyanto', 
                'Basis Data Relasional - Fathansyah', 
                'Algoritma dan Pemrograman - Rinaldi Munir', 
                'Jaringan Komputer - Andrew S. Tanenbaum', 
                'Belajar Python dalam 24 Jam - Katie Cunningham', 
                'Desain UI/UX - Steve Krug', 
                'HTML, CSS, and JavaScript - Jon Duckett', 
                'The Pragmatic Programmer - Andrew Hunt'
            ],
            'Matematika & Statistik' => [
                'Kalkulus Jilid 1 - Purcell', 
                'Statistika Dasar - Sugiyono', 
                'Aljabar Linear Elementer - Howard Anton', 
                'Pengantar Teori Peluang - Sheldon Ross', 
                'Matematika Diskrit - Kenneth H. Rosen', 
                'Metode Penelitian Kuantitatif - Prof. Dr. Sugiyono', 
                'Matematika untuk SMA Kelas X - Kemdikbud', 
                'Geometri Analitik - C. R. Wylie', 
                'Matematika Ekonomi - Alpha C. Chiang', 
                'Analisis Numerik - Richard L. Burden'
            ],
            'Psikologi & Diri' => [
                'Psikologi Umum - Prof. Dr. Bimo Walgito', 
                'Psikologi Pendidikan - Dr. Muhibbin Syah', 
                'Atomic Habits - James Clear', 
                'The Psychology of Money - Morgan Housel', 
                'Mindset - Carol S. Dweck', 
                'Psikologi Sosial - David G. Myers', 
                'How to Win Friends and Influence People - Dale Carnegie', 
                'Psikologi Perkembangan - Elizabeth B. Hurlock', 
                'Terapi Kognitif Perilaku - Aaron T. Beck', 
                'Seni Bersikap Bodo Amat - Mark Manson'
            ],
            'Sains Terapan & Fisika' => [
                'Fisika Dasar Jilid 1 - Halliday & Resnick', 
                'A Brief History of Time - Stephen Hawking', 
                'Kimia Dasar - Raymond Chang', 
                'Biologi Dasar - Campbell', 
                'Kosmos - Carl Sagan', 
                'Mekanika Kuantum - David J. Griffiths', 
                'Astronomi Modern - Neil deGrasse Tyson', 
                'Ilmu Lingkungan - Otto Soemarwoto', 
                'Termodinamika - Yunus A. Cengel', 
                'Sapiens: Riwayat Singkat Umat Manusia - Yuval Noah Harari'
            ],
            'Sejarah & Sosial' => [
                'Sejarah Indonesia Modern - M.C. Ricklefs', 
                'Sapiens: A Brief History of Humankind', 
                'Guns, Germs, and Steel - Jared Diamond', 
                'Pengantar Sosiologi - Soerjono Soekanto', 
                'Negeri 5 Menara - Ahmad Fuadi', 
                'Antropologi Budaya - William A. Haviland', 
                'Sejarah Dunia yang Disembunyikan - Eben Ezer', 
                'Politik Indonesia - Miriam Budiardjo', 
                'Sosiologi Hukum - Satjipto Rahardjo', 
                'Homo Deus - Yuval Noah Harari'
            ]
        ];

        $templateCerita = "Bab 1: Pendahuluan\n\nBuku ini merupakan salah satu karya paling berpengaruh dan sering dijadikan rujukan utama di perpustakaan. Pembaca akan diajak untuk memahami konteks dasar dan sejarah penting dari topik yang dibahas, sehingga memiliki fondasi pemahaman yang kuat sebelum melangkah ke bab selanjutnya.\n\nBab 2: Teori dan Konsep Dasar\n\nPada bab ini, penulis menguraikan berbagai teori fundamental yang menjadi landasan utama. Setiap teori dijelaskan dengan bahasa yang mudah dipahami, disertai dengan contoh-contoh nyata yang terjadi di lapangan agar pembaca dapat langsung mengaplikasikannya dalam kehidupan sehari-hari maupun dalam dunia akademis.\n\nBab 3: Metodologi dan Praktik\n\nBab ketiga berfokus pada penerapan praktis. Pembaca akan dibimbing langkah demi langkah dalam melakukan analisis, mulai dari pengumpulan data, pengolahan, hingga penarikan kesimpulan yang valid dan dapat dipertanggungjawabkan. Bab ini sangat berguna bagi mahasiswa yang sedang menyusun tugas akhir.\n\nBab 4: Studi Kasus dan Analisis\n\nUntuk memperdalam pemahaman, bab ini menyajikan berbagai studi kasus menarik dari dalam dan luar negeri. Pembaca diajak untuk membedah setiap kasus untuk menemukan solusi terbaik dari permasalahan yang ada. Analisis dilakukan secara kritis dan komprehensif.\n\nBab 5: Kesimpulan dan Masa Depan\n\nDi bab terakhir, penulis merangkum seluruh pembahasan dan memberikan pandangan mengenai tren di masa depan. Buku ini ditutup dengan pesan inspiratif agar pembaca terus belajar, berinovasi, dan tidak pernah berhenti mengeksplorasi ilmu pengetahuan.";

        $categories = Category::all();

        foreach ($categories as $kategori) {
            $judulList = $dataBuku[$kategori->name] ?? [
                "Buku Referensi {$kategori->name} Jilid 1", 
                "Buku Referensi {$kategori->name} Jilid 2", 
                "Pengantar Ilmu {$kategori->name}", 
                "Studi Lanjut {$kategori->name}", 
                "Metodologi {$kategori->name}", 
                "Praktik Terbaik {$kategori->name}", 
                "Kumpulan Esai {$kategori->name}", 
                "Panduan Lengkap {$kategori->name}", 
                "Evaluasi dan Analisis {$kategori->name}", 
                "Tren Masa Depan {$kategori->name}"
            ];

            foreach ($judulList as $index => $judul) {
                $parts = explode(' - ', $judul);
                $judulBuku = trim($parts[0]);
                $penulis = isset($parts[1]) ? trim($parts[1]) : 'Dr. ' . $kategori->name . ' Expert';

                Book::create([
                    'title' => $judulBuku,
                    'slug' => Str::slug($judulBuku . '-' . $kategori->id . '-' . $index),
                    'category_id' => $kategori->id,
                    'author' => $penulis,
                    'publisher' => 'Penerbit Erlangga',
                    'year' => rand(2010, 2024),
                    'isbn' => '978-' . rand(1000, 9999) . '-' . rand(100, 999),
                    'description' => 'Buku berjudul ' . $judulBuku . ' ini adalah salah satu koleksi unggulan perpustakaan yang wajib dibaca. Membahas topik secara mendalam dengan bahasa yang mudah dipahami.',
                    'format' => 'PDF',
                    'file_size' => rand(2, 8) . '.' . rand(1, 9) . ' MB',
                    'content' => str_replace('topik yang dibahas', $judulBuku, $templateCerita)
                ]);
            }
        }

        $this->command->info('Mantap! Perpustakaan sekarang terisi dengan buku-buku nyata dan cerita 5 Bab.');
    }
}
