@extends('layouts.user')
@section('title', 'Profil Saya - DIGILIB')

@section('content')
<div style="background: #fff; border-radius: 20px; padding: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center;">
    <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #1d4ed8, #7c3aed); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; font-weight: 800; margin: 0 auto 20px;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
    <h2 style="font-size: 28px; font-weight: 800; color: #0e1d4a; margin-bottom: 5px;">{{ $user->name }}</h2>
    <p style="color: #64748b; margin-bottom: 20px;">{{ $user->email }}</p>
    <span style="background: #e3e9fd; color: #1d4ed8; padding: 8px 20px; border-radius: 99px; font-weight: 700; font-size: 14px;">
        <i class="bi bi-patch-check-fill"></i> Anggota Aktif DIGILIB
    </span>
</div>
@endsection
