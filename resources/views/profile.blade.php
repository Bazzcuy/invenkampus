@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content page-content-narrow">
        <div class="content-card animate-in" style="text-align:center">
            <img src="/foto/profile.png" alt="Profile" style="width:80px;height:80px;border-radius:50%;margin-bottom:1rem;border:3px solid #4A86E8">
            <h2 style="font-weight:800;margin-bottom:.3rem">{{ $user->name }}</h2>
            <p style="color:rgba(255,255,255,0.5);font-size:.9rem;margin-bottom:2rem">{{ $user->email }}</p>

            @if($overdueLoans->isNotEmpty())
                <div class="overdue-banner">
                    <div class="icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="text">
                        <strong>{{ $overdueLoans->count() }} barang melewati batas pengembalian!</strong><br>
                        {{ $overdueLoans->map(fn($l) => $l->item->name)->implode(', ') }} — Segera kembalikan.
                    </div>
                </div>
            @endif

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem">
                <div class="profile-card">
                    <h3 style="display:flex;align-items:center;gap:6px"><i class="bi bi-envelope"></i> Email</h3>
                    <p>{{ $user->email }}</p>
                </div>
                <div class="profile-card">
                    <h3 style="display:flex;align-items:center;gap:6px"><i class="bi bi-telephone"></i> No. HP</h3>
                    <p>{{ $user->phone ?: '-' }}</p>
                </div>
                <div class="profile-card">
                    <h3 style="display:flex;align-items:center;gap:6px"><i class="bi bi-bell"></i> Notifikasi</h3>
                    <p>{{ $stats['unread'] }} belum dibaca</p>
                </div>
                <div class="profile-card">
                    <h3 style="display:flex;align-items:center;gap:6px"><i class="bi bi-clipboard-check"></i> Pinjaman Aktif</h3>
                    <p>{{ $stats['active'] }} barang</p>
                </div>
            </div>

            <div class="menu-buttons">
                <a href="{{ route('notifications.index') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px">
                    <i class="bi bi-bell"></i> Notifikasi
                </a>
                <a href="{{ route('profile.edit') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px">
                    <i class="bi bi-pencil"></i> Edit Profil
                </a>
                <a href="{{ route('loans.index') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px">
                    <i class="bi bi-clipboard-check"></i> Pinjaman Anda
                </a>
                <form method="post" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-danger" style="display:inline-flex;align-items:center;gap:8px">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
