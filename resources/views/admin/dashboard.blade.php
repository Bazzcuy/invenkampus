@extends('layouts.admin')
@section('admin-title', 'Dashboard')
@section('content')
<div style="padding:1.5rem">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="border-left-color:#16a34a">
                <div class="stat-label" style="color:#16a34a">Total Pengguna</div>
                <div class="stat-value">{{ $stats['total_users'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left-color:#1cc88a">
                <div class="stat-label" style="color:#1cc88a">Barang Tersedia</div>
                <div class="stat-value">{{ $stats['available_items'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left-color:#36b9cc">
                <div class="stat-label" style="color:#36b9cc">Peminjaman Aktif</div>
                <div class="stat-value">{{ $stats['active_loans'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="border-left-color:#f6c23e">
                <div class="stat-label" style="color:#f6c23e">Menunggu Persetujuan</div>
                <div class="stat-value">{{ $stats['pending_loans'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold"><i class="bi bi-people me-2"></i>Pengguna Terbaru</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Nama</th><th>Email</th></tr></thead>
                        <tbody>
                            @foreach($stats['recent_users'] as $u)
                                <tr><td>{{ $u->name }}</td><td class="text-muted small">{{ $u->email }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold"><i class="bi bi-clipboard-check me-2"></i>Peminjaman Terbaru</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light"><tr><th>Peminjam</th><th>Barang</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach($stats['recent_loans'] as $l)
                                <tr>
                                    <td>{{ $l->user->name }}</td><td>{{ $l->item->name }}</td>
                                    <td><span class="badge bg-{{ $l->status === 'pending' ? 'warning' : ($l->status === 'disetujui' ? 'success' : 'secondary') }}">{{ $l->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
