@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="animate-in">
        <h1>Selamat datang di<br><span>InvenKampus</span></h1>
        <p>Sistem peminjaman dan pengelolaan barang inventaris kampus Universitas Muhammadiyah Palembang. Mudah, cepat, dan transparan.</p>
        <div class="hero-buttons">
            <a href="{{ route('items.index') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px">
                <i class="bi bi-box-seam"></i> Lihat Barang
            </a>
            @if(!session('user_id'))
                <a href="{{ route('login') }}" class="btn btn-outline">Daftar Akun</a>
            @endif
        </div>
    </div>

    @if($stats)
        <div class="user-stats animate-in" style="margin-top:3rem;width:100%;max-width:700px">
            <div class="user-stat-card">
                <div class="stat-num">{{ $stats['total'] }}</div>
                <div class="stat-label">Total Peminjaman</div>
            </div>
            <div class="user-stat-card">
                <div class="stat-num">{{ $stats['active'] }}</div>
                <div class="stat-label">Peminjaman Aktif</div>
            </div>
            <div class="user-stat-card">
                <div class="stat-num">{{ $stats['unread'] }}</div>
                <div class="stat-label">Notifikasi Baru</div>
            </div>
        </div>
    @endif
</section>

<section class="section-white" id="about">
    <div class="section-container">
        <h2 class="section-title">Tentang <span>Kami</span></h2>
        <div class="about-grid">
            <div class="about-text">
                <p><strong>InvenKampus</strong> adalah sistem manajemen inventaris digital untuk Universitas Muhammadiyah Palembang. Kami menyediakan platform yang efisien dan transparan untuk pengelolaan barang kampus.</p>
                <p>Dengan InvenKampus, proses peminjaman menjadi lebih mudah, terstruktur, dan tercatat dengan baik. Setiap peminjaman terlacak dari pengajuan hingga pengembalian.</p>
            </div>
            <div class="about-image">
                <img src="/foto/invenkampus-about.png" alt="InvenKampus">
            </div>
        </div>
    </div>
</section>

<section class="section-gray" id="cara-kerja">
    <div class="section-container" style="background:transparent;box-shadow:none">
        <h2 class="section-title">Alur <span>Peminjaman</span></h2>
        <p style="text-align:center;margin-bottom:3rem;color:#666">Panduan singkat untuk mahasiswa Universitas Muhammadiyah Palembang</p>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-icon"><i class="bi bi-search"></i></div>
                <h3>1. Cari Barang</h3>
                <p>Temukan barang yang kamu butuhkan di halaman daftar barang.</p>
            </div>
            <div class="step-card">
                <div class="step-icon"><i class="bi bi-clipboard-check"></i></div>
                <h3>2. Ajukan Pinjaman</h3>
                <p>Isi form peminjaman dengan data valid dan tunggu persetujuan admin.</p>
            </div>
            <div class="step-card">
                <div class="step-icon"><i class="bi bi-box-seam"></i></div>
                <h3>3. Ambil & Kembalikan</h3>
                <p>Ambil barang di ruang inventaris dan kembalikan tepat waktu!</p>
            </div>
        </div>
    </div>
</section>

<section class="section-white" id="contact" style="padding-top:0">
    <div class="section-container">
        <h2 class="section-title">Kontak <span>Kami</span></h2>
        <div class="contact-grid">
            <div class="contact-info">
                <h3>Hubungi Kami</h3>
                <div class="contact-item"><div class="contact-icon"><i class="bi bi-geo-alt"></i></div><span>Jl. Jend. Ahmad Yani, 13 Ulu, Palembang</span></div>
                <div class="contact-item"><div class="contact-icon"><i class="bi bi-envelope"></i></div><span>inventaris@ump.ac.id</span></div>
                <div class="contact-item"><div class="contact-icon"><i class="bi bi-telephone"></i></div><span>(0711) 513022</span></div>
            </div>
            <form class="contact-form" onsubmit="event.preventDefault();alert('Pesan terkirim!')">
                <input type="text" placeholder="Nama Anda" required>
                <input type="email" placeholder="Email Anda" required>
                <textarea rows="4" placeholder="Pesan Anda" required></textarea>
                <button type="submit" class="btn btn-primary" style="width:100%">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>

@include('partials.footer')
@endsection
