@extends('layouts.user')
@section('title', 'Pengaturan - DIGILIB')

@section('content')
<h2 style="font-size: 24px; font-weight: 800; color: #0e1d4a; margin-bottom: 24px;">Pengaturan Akun</h2>

<div style="background: #fff; border-radius: 20px; padding: 40px; border: 1px solid #e2e8f0;">
    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- BAGIAN FOTO PROFIL -->
        <div style="display: flex; align-items: center; gap: 24px; margin-bottom: 30px; padding-bottom: 30px; border-bottom: 1px solid #e2e8f0;">
            <div style="width: 90px; height: 90px; border-radius: 50%; background: linear-gradient(135deg, #1d4ed8, #7c3aed); overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <span style="font-size: 36px; font-weight: 800; color: #fff;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                @endif
            </div>
            <div>
                <label style="display: block; font-weight: 700; font-size: 15px; color: #0e1d4a; margin-bottom: 8px;">Ganti Foto Profil</label>
                <input type="file" name="avatar" accept="image/*" style="font-size: 14px; padding: 8px; border: 1px dashed #cbd5e1; border-radius: 8px; width: 100%;">
                <p style="font-size: 12px; color: #64748b; margin-top: 8px;">Pilih dari galeri Anda. Format JPG/PNG (Maks 2MB).</p>
            </div>
        </div>

        <!-- BAGIAN NAMA & EMAIL -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-weight: 600; font-size: 14px; color: #334155; margin-bottom: 8px;">Nama Lengkap</label>
                <input type="text" name="name" value="{{ auth()->user()->name }}" required style="width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 15px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; font-size: 14px; color: #334155; margin-bottom: 8px;">Alamat Email</label>
                <input type="email" name="email" value="{{ auth()->user()->email }}" required style="width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 15px;">
            </div>
        </div>

        <!-- BAGIAN PASSWORD -->
        <div style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 30px;">
            <h3 style="font-size: 16px; font-weight: 700; color: #0e1d4a; margin-bottom: 15px;"><i class="bi bi-shield-lock"></i> Ganti Password</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 8px;">Password Baru </label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ganti" style="width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 8px;">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ketik ulang password baru" style="width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; font-size: 14px;">
                </div>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="padding: 14px 32px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; width: 100%;">Simpan Semua Perubahan</button>
    </form>
</div>
@endsection
