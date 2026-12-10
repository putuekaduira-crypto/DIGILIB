# 📚 DIGILIB — Perpustakaan Digital

**DIGILIB** adalah aplikasi perpustakaan digital berbasis web yang dirancang untuk memudahkan pengguna dalam mencari, melihat, dan mengakses koleksi buku secara online.

Project ini dikembangkan menggunakan Laravel sebagai bagian dari pembelajaran pengembangan aplikasi web, khususnya backend, database, dan pengelolaan data.

## ✨ Fitur Utama

- 📖 **Katalog Buku** — Menampilkan koleksi buku yang tersedia.
- 🔎 **Pencarian Buku** — Memudahkan pengguna menemukan buku.
- 🏷️ **Kategori Buku** — Mengelompokkan buku berdasarkan kategori.
- 👤 **Autentikasi Pengguna** — Fitur registrasi dan login.
- ⭐ **Favorit Buku** — Menyimpan buku favorit pengguna.
- 📚 **Riwayat Membaca** — Mencatat aktivitas membaca pengguna.
- ⬇️ **Download Buku** — Mendukung akses unduhan buku.
- ⚙️ **Dashboard Admin** — Mengelola data buku dan kategori.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.5 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi |
| MySQL | Database |
| HTML5 | Struktur halaman |
| CSS3 | Desain website |
| JavaScript | Interaksi website |
| Blade | Template Laravel |
| Git & GitHub | Version control |

## 📸 Preview Website

Tambahkan screenshot halaman website DIGILIB di bagian ini.

Contoh:
- Homepage
- Katalog Buku
- Detail Buku
- Login dan Register
- Dashboard Admin

## ⚙️ Instalasi

Ikuti langkah berikut untuk menjalankan project secara lokal.

**1. Clone repository**

```bash
git clone https://github.com/putuekaduira-crypto/DIGILIB.git
```

**2. Masuk ke direktori project**

```bash
cd DIGILIB
```

**3. Install dependencies**

```bash
composer install
```

**4. Buat file konfigurasi**

```bash
cp .env.example .env
```

**5. Generate application key**

```bash
php artisan key:generate
```

**6. Konfigurasi database**

Buat database MySQL dengan nama:

```text
digilib_db
```

Kemudian sesuaikan konfigurasi database pada file `.env`.

**7. Jalankan migration**

```bash
php artisan migrate
```

**8. Jalankan aplikasi**

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

## 📁 Struktur Project

```text
DIGILIB/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
└── composer.json
```

## 🎯 Tujuan Pengembangan

DIGILIB dibuat sebagai project pembelajaran untuk memahami pengembangan aplikasi web menggunakan Laravel, pengelolaan database MySQL, penerapan CRUD, autentikasi pengguna, serta pengembangan antarmuka website.

## 👨‍💻 Developer

Dikembangkan oleh **Eksa**

GitHub: [@putuekaduira-crypto](https://github.com/putuekaduira-crypto)

---

<p align="center">
  Made with ❤️ using Laravel
</p>
