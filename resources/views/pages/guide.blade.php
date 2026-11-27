@extends('layouts.user')
@section('title', 'Panduan Peminjaman - DIGILIB')

@section('content')
<div style="background: #fff; border-radius: 20px; padding: 40px; border: 1px solid #e2e8f0; max-width: 800px; margin: 0 auto;">
    <h1 style="font-size: 32px; font-weight: 800; color: #0e1d4a; margin-bottom: 10px;">Panduan Peminjaman Mandiri</h1>
    <p style="color: #64748b; margin-bottom: 30px;">Ikuti langkah-langkah mudah berikut untuk meminjam buku digital di DIGILIB.</p>

    <div style="display: flex; gap: 20px; margin-bottom: 25px;">
        <div style="width: 40px; height: 40px; background: #eff6ff; color: #1d4ed8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0;">1</div>
        <div>
            <h3 style="font-size: 18px; font-weight: 700; color: #0e1d4a; margin-bottom: 5px;">Pilih Buku</h3>
            <p style="color: #64748b; line-height: 1.6;">Buka halaman Katalog Buku, lalu cari buku yang ingin Anda baca berdasarkan judul atau kategori.</p>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 25px;">
        <div style="width: 40px; height: 40px; background: #eff6ff; color: #1d4ed8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0;">2</div>
        <div>
            <h3 style="font-size: 18px; font-weight: 700; color: #0e1d4a; margin-bottom: 5px;">Klik Tombol Pinjam</h3>
            <p style="color: #64748b; line-height: 1.6;">Pada halaman detail buku, klik tombol <b>"Pinjam Buku"</b>. Sistem akan mencatat pinjaman Anda secara otomatis untuk 7 hari ke depan.</p>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 25px;">
        <div style="width: 40px; height: 40px; background: #eff6ff; color: #1d4ed8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; flex-shrink: 0;">3</div>
        <div>
            <h3 style="font-size: 18px; font-weight: 700; color: #0e1d4a; margin-bottom: 5px;">Baca Buku</h3>
            <p style="color: #64748b; line-height: 1.6;">Setelah dipinjam, Anda bisa langsung membaca bukunya dengan mengklik tombol <b>"Baca Buku"</b>. Anda juga bisa melihat daftar pinjaman di menu <b>Pinjaman Saya</b>.</p>
        </div>
    </div>
    
    <div style="background: #f8fafc; border: 1px dashed #cbd5e1; padding: 20px; border-radius: 12px; margin-top: 30px;">
        <p style="color: #64748b; font-size: 14px; margin: 0;"><i class="bi bi-info-circle-fill" style="color: #1d4ed8;"></i> <b>Catatan:</b> Buku yang sudah dipinjam tidak akan bisa dipinjam dua kali oleh pengguna yang sama sampai statusnya selesai/dikembalikan.</p>
    </div>
</div>
@endsection
