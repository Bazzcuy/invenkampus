@extends('layouts.admin')
@section('admin-title', 'Laporan & Riwayat Peminjaman')
@section('content')
<div style="padding:1.5rem">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex gap-2 flex-wrap">
            @php($filters = [''=>'Semua Status','dikembalikan'=>'Dikembalikan','ditolak'=>'Ditolak'])
            @foreach($filters as $key => $label)
                <a href="{{ route('admin.reports.index', $key ? ['status' => $key] : []) }}" class="btn btn-sm {{ $filterStatus === $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
            @endforeach
        </div>
        <a class="btn btn-success btn-sm" href="{{ route('admin.reports.export', $filterStatus ? ['status' => $filterStatus] : []) }}" target="_blank">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
        </a>
    </div>

    @php($statusMap = ['pending'=>'warning','disetujui'=>'success','ditolak'=>'danger','dipinjam'=>'info','dikembalikan'=>'secondary'])
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>ID</th><th>Peminjam</th><th>Barang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($loans as $l)
                        <tr>
                            <td>PJ-{{ str_pad($l->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td><strong>{{ $l->user->name }}</strong><br><small class="text-muted">{{ $l->user->email }}</small></td>
                            <td>{{ $l->item->name }}<br><small class="text-muted">{{ $l->item->code }}</small></td>
                            <td>{{ $l->borrowed_at->translatedFormat('d/m/Y') }}</td>
                            <td>{{ $l->due_at->translatedFormat('d/m/Y') }}</td>
                            <td><span class="badge bg-{{ $statusMap[$l->status] ?? 'secondary' }}">{{ $l->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($loans->isEmpty())<p class="text-center text-muted py-3">Tidak ada riwayat peminjaman</p>@endif
        </div>
    </div>
</div>
@endsection
