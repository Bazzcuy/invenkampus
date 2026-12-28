@extends('layouts.admin')
@section('admin-title', 'Manajemen Peminjaman')
@section('content')
<div style="padding:1.5rem">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex gap-2 flex-wrap">
            @php($filters = [''=>'Semua Status','reserved'=>'Menunggu Persetujuan','disetujui'=>'Siap Diambil','dipinjam'=>'Sedang Dipinjam','dikembalikan'=>'Selesai','ditolak'=>'Ditolak','dibatalkan_otomatis'=>'Dibatalkan / Kadaluarsa'])
            @foreach($filters as $key => $label)
                <a href="{{ route('admin.loans.index', $key ? ['status' => $key] : []) }}" class="btn btn-sm {{ $filterStatus === $key ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    @php($statusMap = ['reserved'=>'warning','disetujui'=>'primary','dipinjam'=>'info','dikembalikan'=>'success','dibatalkan_otomatis'=>'danger','ditolak'=>'danger'])
    @php($labelMap = ['reserved'=>'MENUNGGU PERSETUJUAN','disetujui'=>'SIAP DIAMBIL','dibatalkan_otomatis'=>'BATAL OTOMATIS'])
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>ID</th><th>Peminjam</th><th>Barang</th><th>Tanggal</th><th>Status & Bukti</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($loans as $l)
                        <tr>
                            <td>PJ-{{ str_pad($l->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td><strong>{{ $l->user->name }}</strong><br><small class="text-muted">{{ $l->user->email }}</small></td>
                            <td>{{ $l->item->name }}<br><small class="text-muted">{{ $l->item->code }}</small></td>
                            <td>
                                <div class="d-flex flex-column text-muted small">
                                    <span>Pinjam: <b>{{ $l->borrowed_at->translatedFormat('d/m/Y') }}</b></span>
                                    <span>Kembali: <b>{{ $l->due_at->translatedFormat('d/m/Y') }}</b></span>
                                    @if($l->status === 'dipinjam' && $l->due_at->isPast())
                                        <span class="text-danger fw-bold mt-1"><i class="bi bi-exclamation-triangle"></i> Jatuh Tempo</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $statusMap[$l->status] ?? 'secondary' }} mb-2 d-inline-block">{{ $labelMap[$l->status] ?? strtoupper($l->status) }}</span>
                                <div class="d-flex gap-1 flex-wrap">
                                    @if($l->condition_photo_before)<a href="{{ $l->condition_photo_before }}" target="_blank" class="btn btn-outline-info btn-sm py-0 px-1" title="Foto Pengambilan"><i class="bi bi-camera"></i> Ambil</a>@endif
                                    @if($l->condition_photo_after)<a href="{{ $l->condition_photo_after }}" target="_blank" class="btn btn-outline-success btn-sm py-0 px-1" title="Foto Pengembalian"><i class="bi bi-camera"></i> Kembali</a>@endif
                                </div>
                            </td>
                            <td>
                                @if($l->status === 'reserved')
                                    <div class="d-flex gap-1">
                                        <form method="post" action="{{ route('admin.loans.approve', $l) }}">
                                            @csrf
                                            <button class="btn btn-success btn-sm" title="Setujui Reservasi"><i class="bi bi-check-circle"></i> Setujui</button>
                                        </form>
                                        <form method="post" action="{{ route('admin.loans.reject', $l) }}" onsubmit="return setCatatan(this)">
                                            @csrf
                                            <input type="hidden" name="catatan">
                                            <button class="btn btn-danger btn-sm" title="Tolak Reservasi"><i class="bi bi-x-circle"></i> Tolak</button>
                                        </form>
                                    </div>
                                @endif
                                @if($l->status === 'dipinjam')
                                    <form method="post" action="{{ route('admin.loans.return', $l) }}">
                                        @csrf
                                        <button class="btn btn-secondary btn-sm" title="Tandai Dikembalikan (Manual)"><i class="bi bi-arrow-return-left"></i> Paksa Selesai</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if($loans->isEmpty())<p class="text-center text-muted py-3">Tidak ada data peminjaman aktif</p>@endif
        </div>
    </div>
</div>
<script>
function setCatatan(form) {
    const catatan = prompt('Alasan pembatalan (opsional):');
    if (catatan === null) return false;
    form.catatan.value = catatan;
    return true;
}
</script>
@endsection
