@extends('admin.layout')

@section('title', 'DIGILIB - Profil Admin')

@section('content')
<style>
    /* CSS Khusus Halaman Ini */
    .prof-container { font-family: 'Inter', sans-serif; }
    .prof-header { margin-bottom: 24px; }
    .prof-breadcrumb { font-size: 13px; color: #64748b; margin-bottom: 8px; font-weight: 500; }
    .prof-breadcrumb span { color: #1d4ed8; }
    .prof-title { font-size: 26px; font-weight: 800; color: #0f172a; margin-bottom: 8px; letter-spacing: -0.5px; }
    .prof-subtitle { font-size: 14px; color: #64748b; max-width: 750px; line-height: 1.5; }
    
    .prof-grid { display: grid; grid-template-columns: 320px 1fr; gap: 24px; align-items: start; }
    .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); }
    
    /* Kolom Kiri */
    .avatar-box { width: 100px; height: 100px; border-radius: 50%; background: #e3e9fd; color: #1d4ed8; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: 800; margin: 0 auto 16px; overflow: hidden; border: 4px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .avatar-box img { width: 100%; height: 100%; object-fit: cover; }
    .prof-name { font-size: 20px; font-weight: 800; color: #0f172a; text-align: center; margin-bottom: 4px; }
    .prof-email { font-size: 13px; color: #64748b; text-align: center; margin-bottom: 16px; }
    .badge-super { background: #fef3c7; color: #b45309; padding: 6px 16px; border-radius: 99px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; margin: 0 auto; }
    
    .btn-outline { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #334155; font-weight: 600; font-size: 13px; cursor: pointer; transition: 0.2s; }
    .btn-outline:hover { background: #f8fafc; }

    /* Kartu ID Digital */
    .id-card { background: #0b1e48; border-radius: 16px; padding: 20px; color: #fff; position: relative; overflow: hidden; }
    .id-card::before { content: ""; position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%; }
    .id-top { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #94a3b8; margin-bottom: 20px; }
    .id-name { font-size: 18px; font-weight: 800; margin-bottom: 4px; }
    .id-role { font-size: 11px; color: #93c5fd; margin-bottom: 24px; letter-spacing: 0.5px; }
    .id-bottom { display: flex; justify-content: space-between; align-items: flex-end; }
    .id-label { font-size: 9px; color: #94a3b8; margin-bottom: 4px; text-transform: uppercase; }
    .id-value { font-size: 14px; font-weight: 700; font-family: monospace; }

    /* Kolom Kanan */
    .form-section-title { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { display: flex; flex-direction: column; gap: 8px; }
    .form-group label { font-size: 13px; font-weight: 700; color: #334155; }
    .form-control { padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #0f172a; outline: none; background: #fff; width: 100%; transition: 0.2s; }
    .form-control:focus { border-color: #1d4ed8; box-shadow: 0 0 0 3px rgba(29,78,216,0.1); }
    .form-control:disabled { background: #f8fafc; color: #64748b; cursor: not-allowed; }
    
    .btn-primary { background: #1d4ed8; color: #fff; padding: 12px 24px; border-radius: 8px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; }
    .btn-primary:hover { background: #1e40af; }

    .security-note { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; display: flex; gap: 12px; margin-bottom: 20px; }
    .security-note i { color: #1d4ed8; font-size: 20px; }
    .security-note p { font-size: 13px; color: #64748b; line-height: 1.5; margin: 0; }

    .strength-meter { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
    .strength-bar { flex: 1; height: 6px; background: #e2e8f0; border-radius: 99px; overflow: hidden; }
    .strength-fill { height: 100%; width: 80%; background: #22c55e; border-radius: 99px; }
    .strength-text { font-size: 12px; font-weight: 700; color: #16a34a; }

    .toggle-row { display: flex; justify-content: space-between; align-items: center; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
    .toggle-info { display: flex; align-items: center; gap: 12px; }
    .toggle-info i { font-size: 24px; color: #1d4ed8; }
    .toggle-info h4 { font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .toggle-info p { font-size: 12px; color: #64748b; margin: 0; }
    .toggle-switch { width: 44px; height: 24px; background: #1d4ed8; border-radius: 99px; position: relative; cursor: pointer; }
    .toggle-switch::after { content: ""; position: absolute; top: 2px; right: 2px; width: 20px; height: 20px; background: #fff; border-radius: 50%; }

    .admin-badges {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
    margin-top: 18px;
}

.badge-admin,
.badge-verified {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 700;
}

.badge-admin {
    background: #e0e7ff;
    color: #253b80;
}

.badge-verified {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #86efac;
}
</style>

<div class="prof-container"> 
    <div class="prof-header">

        <div class="prof-breadcrumb">
            Admin <i class="bi bi-chevron-right"></i>
            <span>Super Admin</span>
        </div>

        <h1 class="prof-title">
            Profil Administrator & Keamanan Akun
        </h1>

        <div class="admin-badges">

            <span class="badge-admin">
                <i class="bi bi-shield"></i>
                Super Admin (Akses Penuh)
            </span>

            <span class="badge-verified">
                <i class="bi bi-patch-check"></i>
                Terverifikasi Kemdikbud / Perpustakaan Nasional
            </span>

        </div>

        <p class="prof-subtitle">
            Kelola informasi identitas Super Admin, Kredensial autentikasi sistem perpustakaan digital<br>
             token akses, API, dan preferensi keamanan Super Admin.
        </p>

    </div>
</div>

    <div class="prof-grid">
        <!-- KOLOM KIRI -->
        <div>
            <div class="card" style="text-align: center;">
                <div class="avatar-box">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <h2 class="prof-name">{{ auth()->user()->name }}</h2>
                <p class="prof-email">{{ auth()->user()->email }}</p>
                
                <div class="badge-super">
                    👑 Super Admin • Aktif
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button class="btn-outline"><i class="bi bi-image"></i> Ganti Foto</button>
                    <button class="btn-outline"><i class="bi bi-trash"></i> Hapus Foto</button>
                </div>
            </div>

            <!-- Kartu ID Digital -->
            <div class="id-card">
                <div class="id-top">
                    <span><i class="bi bi-journal-bookmark-fill"></i> DIGILIB • KEMDIKBUD</span>
                    <span>SMART PASS</span>
                </div>
                <div class="id-name">{{ strtoupper(auth()->user()->name) }}</div>
                <div class="id-role">SUPER ADMINISTRATOR</div>
                <div class="id-bottom">
                    <div>
                        <div class="id-label">ID Anggota</div>
                        <div class="id-value">#{{ str_pad(auth()->user()->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <i class="bi bi-qr-code" style="font-size: 36px;"></i>
                </div>
            </div>
            
            <button class="btn-outline" style="margin-top: 16px;"><i class="bi bi-download"></i> Unduh ID Card (PDF)</button>
        </div>

        <!-- KOLOM KANAN -->
        <div>
            <!-- Biodata -->
            <div class="card">
                <h3 class="form-section-title"><i class="bi bi-person-vcard" style="color: #1d4ed8;"></i> Informasi Biodata & Super Admin</h3>
                 <p class="prof-subtitle">
                    Identitas resmi yang terhubung dengan registri kepegawaian dan portal sekolah
                 </p>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Email </label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon / WhatsApp</label>
                        <input type="text" class="form-control" value="+62 812-3456-7890" placeholder="Belum diatur">
                    </div>
                    <div class="form-group">
                        <label>Unit Kerja</label>
                        <input type="text" class="form-control" value="Super Administrator" readonly>
                    </div>
                </div>
                <div style="text-align: right;">
                    <button class="btn-primary"><i class="bi bi-check-circle"></i>Simpan perubahan</button>
                </div>
            </div>

            <!-- Keamanan -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 class="form-section-title" style="margin-bottom: 0;"><i class="bi bi-shield-lock" style="color: #1d4ed8;"></i> Keamanan Kredensial & Kata Sandi</h3>
                    <a href="#" style="font-size: 13px; color: #1d4ed8; text-decoration: none; font-weight: 600;">Lupa sandi?</a>
                </div>

                <div class="security-note">
                    <i class="bi bi-info-circle-fill"></i>
                    <p>Wajib diperbarui berkala setiap 90 hari untuk menjaga integritas data perpustakaan. Minimal 12 karakter, huruf besar, kecil, angka, dan karakter khusus.</p>
                </div>

                <div class="form-grid">
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Kata Sandi Saat Ini</label>
                        <input type="password" class="form-control" value="............" placeholder="Masukkan kata sandi saat ini">
                    </div>
                    <div class="form-group">
                        <label>Kata Sandi Baru</label>
                        <input type="password" class="form-control" placeholder="Masukkan kata sandi baru">
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Kata Sandi Baru</label>
                        <input type="password" class="form-control" placeholder="Ketik ulang kata sandi">
                    </div>
                </div>

                <div class="strength-meter">
                    <div class="strength-bar"><div class="strength-fill"></div></div>
                    <span class="strength-text"><i class="bi bi-check-circle-fill"></i> Sangat Kuat (100%)</span>
                </div>

                <div class="toggle-row">
                    <div class="toggle-info">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <h4>Autentikasi Dua Faktor (2FA) <span style="background: #dcfce7; color: #16a34a; padding: 2px 8px; border-radius: 99px; font-size: 10px; margin-left: 8px;">Aktif</span></h4>
                            <p>Menggunakan Google Authenticator / TOTP Hardware Key.</p>
                        </div>
                    </div>
                    <div class="toggle-switch"></div>
                </div>

                <div style="text-align: right;">
                    <button class="btn-primary"><i class="bi bi-key"></i> Perbarui Kata Sandi</button>
                </div>
            </div>

            <!-- Riwayat Login -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 class="form-section-title" style="margin-bottom: 0;"><i class="bi bi-clock-history" style="color: #1d4ed8;"></i> Riwayat Login Aktif & Perangkat</h3>
                    <button style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">Keluarkan dari Semua Perangkat</button>
                </div>
                
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; padding: 16px; border-radius: 8px;">
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <i class="bi bi-laptop" style="font-size: 24px; color: #64748b;"></i>
                            <div>
                                <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Chrome / macOS <span style="background: #dcfce7; color: #16a34a; padding: 2px 8px; border-radius: 99px; font-size: 10px; margin-left: 8px;">Sesi Ini</span></div>
                                <div style="font-size: 12px; color: #64748b;">IP: 127.0.0.1 (Localhost)</div>
                            </div>
                        </div>
                        <span style="font-size: 12px; color: #64748b;">Terhubung Sekarang</span>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; padding: 16px; border-radius: 8px;">
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <i class="bi bi-phone" style="font-size: 24px; color: #64748b;"></i>
                            <div>
                                <div style="font-size: 14px; font-weight: 700; color: #0f172a;">Safari / iPhone 14 Pro</div>
                                <div style="font-size: 12px; color: #64748b;">IP: 192.168.1.45 (WiFi)</div>
                            </div>
                        </div>
                        <span style="font-size: 12px; color: #64748b;">2 jam lalu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
