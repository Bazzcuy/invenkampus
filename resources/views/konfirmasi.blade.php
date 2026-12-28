@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content" style="display:flex;align-items:center;justify-content:center">
        <div class="content-card animate-in" style="text-align:center;max-width:550px">
            <div style="color:#5efc82;margin-bottom:1rem"><i class="bi bi-check-circle-fill" style="font-size:5rem"></i></div>
            <h2 style="font-weight:800;margin-bottom:.8rem">Peminjaman Berhasil Diajukan!</h2>
            <p style="color:rgba(255,255,255,0.6);margin-bottom:2rem;line-height:1.6">
                Permintaan peminjaman <strong>{{ $nama_barang }}</strong> telah berhasil dikirim.
                Admin akan meninjau dan menyetujui permintaan Anda. Periksa halaman notifikasi untuk update status.
            </p>
            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
                <a href="{{ route('loans.index') }}" class="btn btn-primary" style="display:inline-flex;align-items:center;gap:8px"><i class="bi bi-clipboard-check"></i> Lihat Pinjaman</a>
                <a href="{{ route('home') }}" class="btn btn-outline" style="display:inline-flex;align-items:center;gap:8px"><i class="bi bi-house"></i> Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</div>
@endsection
