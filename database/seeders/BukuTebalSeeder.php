<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Str;

class BukuTebalSeeder extends Seeder
{
    public function run()
    {
        // Hapus buku lama
        Book::query()->delete();

        $dataBuku = [
            'Sastra & Fiksi' => ['Laskar Pelangi - Andrea Hirata', 'Bumi Manusia - Pramoedya Ananta Toer', 'Perahu Kertas - Dee Lestari', 'Pulang - Leila S. Chudori', 'Cantik Itu Luka - Eka Kurniawan'],
            'Ekonomi & Bisnis' => ['Rich Dad Poor Dad - Robert T. Kiyosaki', 'The Lean Startup - Eric Ries', 'Pengantar Ilmu Ekonomi - Sadono Sukirno', 'Manajemen Pemasaran - Philip Kotler', 'Zero to One - Peter Thiel'],
            'Teknologi Informasi' => ['Clean Code - Robert C. Martin', 'Pemrograman Web dengan PHP & MySQL - Abdul Kadir', 'Kecerdasan Buatan - Suyanto', 'Basis Data Relasional - Fathansyah', 'Algoritma dan Pemrograman - Rinaldi Munir'],
            'Matematika & Statistik' => ['Kalkulus Jilid 1 - Purcell', 'Statistika Dasar - Sugiyono', 'Aljabar Linear Elementer - Howard Anton', 'Matematika Diskrit - Kenneth H. Rosen', 'Metode Penelitian Kuantitatif - Prof. Dr. Sugiyono'],
            'Psikologi & Diri' => ['Psikologi Umum - Prof. Dr. Bimo Walgito', 'Atomic Habits - James Clear', 'The Psychology of Money - Morgan Housel', 'Mindset - Carol S. Dweck', 'Seni Bersikap Bodo Amat - Mark Manson'],
            'Sains Terapan & Fisika' => ['Fisika Dasar Jilid 1 - Halliday & Resnick', 'A Brief History of Time - Stephen Hawking', 'Kimia Dasar - Raymond Chang', 'Biologi Dasar - Campbell', 'Kosmos - Carl Sagan'],
            'Sejarah & Sosial' => ['Sejarah Indonesia Modern - M.C. Ricklefs', 'Sapiens - Yuval Noah Harari', 'Guns, Germs, and Steel - Jared Diamond', 'Pengantar Sosiologi - Soerjono Soekanto', 'Negeri 5 Menara - Ahmad Fuadi'],
            'Umum' => ['Kamus Besar Bahasa Indonesia', 'Buku Pintar Ensiklopedia', 'Atlas Dunia Modern', 'Panduan Menulis Kreatif', 'Kumpulan Puisi Chairil Anwar']
        ];

        // Paragraf dasar untuk di-looping
        $paragrafDasar = "Pada bab ini, penulis menguraikan berbagai teori fundamental yang menjadi landasan utama dari topik yang sedang dibahas. Setiap teori dijelaskan dengan bahasa yang mudah dipahami, disertai dengan contoh-contoh nyata yang terjadi di lapangan agar pembaca dapat langsung mengaplikasikannya dalam kehidupan sehari-hari. Pembaca diajak untuk memahami konteks dasar dan sejarah penting dari topik ini, sehingga memiliki fondasi pemahaman yang kuat sebelum melangkah ke bab selanjutnya. Analisis dilakukan secara kritis dan komprehensif, mengeksplorasi setiap sudut pandang yang relevan.";

        $categories = Category::all();

        foreach ($categories as $kategori) {
            $judulList = $dataBuku[$kategori->name] ?? ['Buku Referensi 1', 'Buku Referensi 2', 'Buku Referensi 3', 'Buku Referensi 4', 'Buku Referensi 5'];

            foreach ($judulList as $index => $judul) {
                $parts = explode(' - ', $judul);
                $judulBuku = trim($parts[0]);
                $penulis = isset($parts[1]) ? trim($parts[1]) : 'Dr. ' . $kategori->name . ' Expert';

                // Bikin cerita tebal (5 Bab, tiap bab di-loop 8x)
                $ceritaTebal = "";
                for ($bab = 1; $bab <= 5; $bab++) {
                    $ceritaTebal .= "\n\nBAB {$bab}: PEMBAHASAN MENDALAM\n\n";
                    for ($i = 0; $i < 8; $i++) {
                        $ceritaTebal .= str_replace('topik ini', $judulBuku, $paragrafDasar) . "\n\n";
                    }
                }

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
                    'content' => "PROLOG\n\n" . $judulBuku . " adalah sebuah karya yang sangat menginspirasi. Buku ini telah mengubah cara pandang banyak orang di seluruh dunia." . $ceritaTebal . "\n\nEPILOG\n\nDemikianlah pembahasan lengkap dari buku ini. Semoga bermanfaat bagi para pembaca sekalian."
                ]);
            }
        }

        $this->command->info('Mantap! Semua buku sekarang sudah sangat tebal (seperti novel 200 halaman).');
    }
}
