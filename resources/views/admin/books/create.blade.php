@extends('admin.layout')

@section('title', 'Tambah Buku - DIGILIB')

@section('content')
<style>
    /* CSS KHUSUS FORM INI (Dikunci agar tidak bentrok) */
    .custom-form-wrapper { font-family: 'Inter', sans-serif; max-width: 1200px; margin: 0 auto; color: #0f172a; }
    .custom-form-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; flex-wrap: wrap; gap: 15px; }
    .custom-form-title { font-size: 26px; font-weight: 800; margin-bottom: 8px; }
    .custom-form-subtitle { font-size: 14px; color: #64748b; }
    
    .custom-grid { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .custom-grid { grid-template-columns: 1fr; } }
    
    .custom-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); margin-bottom: 24px; }
    .custom-card-title { font-size: 16px; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
    
    .custom-fg { margin-bottom: 16px; }
    .custom-fg label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px; }
    .custom-fg label span { color: #dc2626; }
    .custom-input { width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; transition: 0.2s; background: #fff; color: #0f172a; }
    .custom-input:focus { border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
    .custom-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    
    /* Editor Toolbar Dummy */
    .custom-editor-toolbar { border: 1px solid #cbd5e1; border-bottom: none; border-radius: 8px 8px 0 0; padding: 8px 12px; display: flex; gap: 12px; background: #f8fafc; color: #64748b; font-size: 14px; }
    .custom-editor-area { border: 1px solid #cbd5e1; border-radius: 0 0 8px 8px; padding: 12px; min-height: 120px; font-size: 14px; outline: none; width: 100%; }

    /* Upload Area */
    .custom-upload { border: 2px dashed #cbd5e1; border-radius: 12px; padding: 30px 20px; text-align: center; background: #f8fafc; cursor: pointer; transition: 0.2s; display: block; }
    .custom-upload:hover { border-color: #1d4ed8; background: #eff6ff; }
    .custom-upload i { font-size: 32px; color: #1d4ed8; margin-bottom: 12px; display: block; }
    .custom-upload p { font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 4px; }
    .custom-upload span { font-size: 11px; color: #64748b; }

    /* Radio & Switch */
    .custom-radio-group { display: flex; flex-direction: column; gap: 12px; margin-top: 10px; margin-bottom: 24px; }
    .custom-radio-label { display: flex; gap: 12px; align-items: flex-start; cursor: pointer; }
    .custom-radio-label input { margin-top: 4px; accent-color: #1d4ed8; width: 16px; height: 16px; }
    .custom-radio-text strong { display: block; font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
    .custom-radio-text span { font-size: 12px; color: #64748b; line-height: 1.4; display: block; }

    .custom-switch-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
    .custom-switch-label { font-size: 13px; font-weight: 600; color: #334155; }
    .custom-switch { position: relative; display: inline-block; width: 40px; height: 22px; flex-shrink: 0; }
    .custom-switch input { opacity: 0; width: 0; height: 0; }
    .custom-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .4s; border-radius: 34px; }
    .custom-slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
    .custom-switch input:checked + .custom-slider { background-color: #1d4ed8; }
    .custom-switch input:checked + .custom-slider:before { transform: translateX(18px); }

    .custom-btn { background: #1d4ed8; color: white; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 14px; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: 0.2s; width: 100%; text-decoration: none; }
    .custom-btn:hover { background: #1e40af; }
</style>

<form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="custom-form-wrapper">
    @csrf
    <div class="custom-form-header">
        <div>
            <h1 class="custom-form-title">Tambah Koleksi Buku Baru</h1>
            <p class="custom-form-subtitle">Isi metadata buku, unggah berkas PDF berlisensi, dan tentukan status visibilitas katalog.</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('admin.books.index') }}" class="custom-input" style="text-decoration: none; background: #fff; font-weight: 600; width: auto;">Batal</a>
            <button type="submit" class="custom-btn" style="width: auto;"><i class="bi bi-cloud-arrow-up"></i> Simpan</button>
        </div>
    </div>

    <div class="custom-grid">
        <!-- KOLOM KIRI -->
        <div>
            <div class="custom-card">
                <h2 class="custom-card-title"><i class="bi bi-card-text" style="color: #1d4ed8;"></i> Informasi Metadata Buku</h2>
                
                <div class="custom-fg">
                    <label>Judul Utama Buku <span>*</span></label>
                    <input type="text" name="title" class="custom-input" required placeholder="Contoh: Clean Architecture: Panduan Praktis...">
                </div>

                <div class="custom-fg">
                    <label>Subjudul / Keterangan Edisi</label>
                    <input type="text" name="subtitle" class="custom-input" placeholder="Contoh: Edisi Terjemahan Indonesia Revisi 2">
                </div>

                <div class="custom-row">
                    <div class="custom-fg">
                        <label>Penulis <span>*</span></label>
                        <input type="text" name="author" class="custom-input" required placeholder="Nama penulis">
                    </div>
                    <div class="custom-fg">
                        <label>Penerbit <span>*</span></label>
                        <input type="text" name="publisher" class="custom-input" required placeholder="Nama penerbit">
                    </div>
                </div>

                <div class="custom-row" style="grid-template-columns: 1fr 1fr 1fr;">
                    <div class="custom-fg">
                        <label>Tahun <span>*</span></label>
                        <input type="number" name="year" class="custom-input" required placeholder="2024">
                    </div>
                    <div class="custom-fg">
                        <label>ISBN <span>*</span></label>
                        <input type="text" name="isbn" class="custom-input" required placeholder="978-602...">
                    </div>
                    <div class="custom-fg">
                        <label>Halaman</label>
                        <input type="number" name="pages" class="custom-input" placeholder="432">
                    </div>
                </div>

                <div class="custom-row">
                    <div class="custom-fg">
                        <label>Kategori <span>*</span></label>
                        <select name="category_id" class="custom-input" required>
                            <option value="">Pilih Kategori...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="custom-fg">
                        <label>Bahasa</label>
                        <select class="custom-input">
                            <option>Bahasa Indonesia</option>
                            <option>English</option>
                        </select>
                    </div>
                </div>

                <div class="custom-fg">
                    <label>Sinopsis & Deskripsi Lengkap</label>
                    <div class="custom-editor-toolbar">
                        <i class="bi bi-type-bold"></i> <i class="bi bi-type-italic"></i> <i class="bi bi-list-ul"></i> <i class="bi bi-link-45deg"></i>
                    </div>
                    <textarea name="description" class="custom-editor-area" placeholder="Tulis ringkasan buku di sini..."></textarea>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN -->
        <div>
            <div class="custom-card">
                <h2 class="custom-card-title"><i class="bi bi-image" style="color: #1d4ed8;"></i> Sampul Buku</h2>
                <label class="custom-upload">
                    <input type="file" name="cover_image" accept="image/*" style="display: none;">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <p>Tarik file cover ke sini</p>
                    <span>atau klik untuk memilih</span>
                </label>
            </div>

            <div class="custom-card">
                <h2 class="custom-card-title"><i class="bi bi-file-earmark-pdf" style="color: #dc2626;"></i> Berkas Digital</h2>
                <label class="custom-upload" style="border-color: #fca5a5; background: #fef2f2;">
                    <input type="file" name="file_path" accept=".pdf" style="display: none;">
                    <i class="bi bi-file-pdf" style="color: #dc2626;"></i>
                    <p style="color: #991b1b;">Unggah versi resmi PDF</p>
                    <span style="color: #f87171;">Maksimal 10MB</span>
                </label>
            </div>

            <div class="custom-card">
                <h2 class="custom-card-title"><i class="bi bi-gear" style="color: #1d4ed8;"></i> Status Publikasi</h2>
                
                <div class="custom-radio-group">
                    <label class="custom-radio-label">
                        <input type="radio" name="status" value="published" checked>
                        <div class="custom-radio-text">
                            <strong>Publikasi / Tampil Sekarang</strong>
                            <span>Buku langsung dapat dilihat dan dipinjam oleh anggota.</span>
                        </div>
                    </label>
                    <label class="custom-radio-label">
                        <input type="radio" name="status" value="draft">
                        <div class="custom-radio-text">
                            <strong>Draft / Simpan Sementara</strong>
                            <span>Hanya disimpan di dasbor, belum tampil di katalog publik.</span>
                        </div>
                    </label>
                </div>

                <div class="custom-switch-row">
                    <span class="custom-switch-label">Izinkan Unduh Offline</span>
                    <label class="custom-switch"><input type="checkbox" checked><span class="custom-slider"></span></label>
                </div>
                <div class="custom-switch-row">
                    <span class="custom-switch-label">Tampilkan di Rekomendasi</span>
                    <label class="custom-switch"><input type="checkbox" checked><span class="custom-slider"></span></label>
                </div>

                <button type="submit" class="custom-btn" style="margin-top: 24px;"><i class="bi bi-send"></i> Simpan & Publikasikan</button>
            </div>
        </div>
    </div>
</form>
@endsection
