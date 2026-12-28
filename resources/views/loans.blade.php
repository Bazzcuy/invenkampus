@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content">
        <a href="{{ route('profile') }}" class="btn btn-back animate-in" style="margin-bottom:1.5rem">← Kembali</a>
        <h2 class="animate-in" style="font-weight:800;margin-bottom:1.5rem;display:flex;align-items:center;gap:10px">
            <i class="bi bi-clipboard-check" style="color:#4A86E8"></i> Pinjaman Anda
        </h2>

        @if(session('success'))<div class="alert alert-success animate-in">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger animate-in">{{ session('error') }}</div>@endif

        @php($tabs = ['semua'=>'Semua','reserved'=>'Menunggu Persetujuan','disetujui'=>'Siap Diambil','dipinjam'=>'Aktif Dipinjam','dikembalikan'=>'Selesai','ditolak'=>'Ditolak','dibatalkan_otomatis'=>'Batal Otomatis'])
        <div class="animate-in" style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem">
            @foreach($tabs as $key => $label)
                <button type="button" onclick="umpFilterTab('{{ $key }}')" data-tab="{{ $key }}" class="btn umpTabBtn {{ $key === 'semua' ? 'btn-primary' : 'btn-back' }}" style="padding:.4rem 1rem;font-size:.85rem">{{ $label }}</button>
            @endforeach
        </div>

        @if($loans->isEmpty())
            <div class="empty-state animate-in">
                <div style="display:flex;justify-content:center;margin-bottom:1rem;color:rgba(255,255,255,0.3)"><i class="bi bi-box2" style="font-size:4rem"></i></div>
                <p>Belum ada peminjaman</p>
            </div>
        @else
            @foreach($loans as $loan)
                @php($isOverdue = in_array($loan->status, ['disetujui','dipinjam']) && $loan->due_at->isPast())
                <div class="content-card animate-in umpLoanRow" data-status="{{ $loan->status }}" style="margin-bottom:1rem;padding:1.2rem;display:flex;flex-direction:column;gap:.8rem">
                    @if($isOverdue)
                        <div class="overdue-banner" style="padding:.6rem 1rem"><span class="icon"><i class="bi bi-exclamation-triangle"></i></span><span class="text">Melewati batas pengembalian!</span></div>
                    @endif

                    <div style="display:flex;gap:1rem;align-items:center">
                        <img src="{{ $loan->item->image ?: '/foto/invenkampus-bg.png' }}" alt="" style="width:60px;height:60px;border-radius:10px;object-fit:cover">
                        <div style="flex:1">
                            <strong>{{ $loan->item->name }}</strong> <span style="color:rgba(255,255,255,0.4);font-size:.8rem">({{ $loan->item->code }})</span>
                            <div style="font-size:.85rem;color:rgba(255,255,255,0.5);margin-top:.2rem">
                                {{ $loan->borrowed_at->translatedFormat('d F Y') }} — {{ $loan->due_at->translatedFormat('d F Y') }}
                            </div>
                        </div>
                        @include('partials.status-badge', ['status' => $loan->status])
                    </div>

                    <div style="display:flex;justify-content:flex-end;gap:.5rem">
                        @if($loan->status === 'reserved')
                            <span style="font-size:.8rem;color:rgba(255,255,255,0.5);align-self:center"><i class="bi bi-hourglass-split"></i> Menunggu persetujuan admin</span>
                        @endif
                        @if($loan->status === 'disetujui')
                            <button type="button" class="btn btn-primary" style="padding:.4rem 1rem;font-size:.85rem;display:inline-flex;align-items:center;gap:6px"
                                onclick="umpOpenModal({{ $loan->id }}, 'ambil', @js($loan->item->name))"><i class="bi bi-camera"></i> Ambil Barang</button>
                        @endif
                        @if($loan->status === 'dipinjam')
                            <button type="button" style="padding:.4rem 1rem;font-size:.85rem;background:#3b82f6;color:#fff;border:none;border-radius:6px;cursor:pointer;display:inline-flex;align-items:center;gap:6px"
                                onclick="umpOpenModal({{ $loan->id }}, 'kembali', @js($loan->item->name))"><i class="bi bi-arrow-counterclockwise"></i> Kembalikan</button>
                        @endif
                    </div>

                    @if($loan->admin_note)
                        <div style="background:rgba(255,255,255,0.05);padding:.6rem .8rem;border-radius:8px;font-size:.85rem;color:rgba(255,255,255,0.6);display:flex;align-items:flex-start;gap:8px">
                            <i class="bi bi-chat-left-text" style="margin-top:2px"></i>
                            <span>Admin: {{ $loan->admin_note }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

    <div id="umpActionModal" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.7);align-items:center;justify-content:center;z-index:9999">
        <div class="content-card" style="padding:2rem;max-width:400px;width:90%;display:flex;flex-direction:column;gap:1rem">
            <h3 style="margin:0;color:#fff" id="umpModalTitle"></h3>
            <p style="margin:0;color:rgba(255,255,255,0.6);font-size:.9rem" id="umpModalDesc"></p>
            <form method="post" id="umpModalForm" enctype="multipart/form-data">
                @csrf @method('PUT')
                <input type="file" name="foto" id="umpFoto" accept="image/*"
                    style="width:100%;padding:.8rem;border-radius:8px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.05);color:#fff" required>
                <small style="color:rgba(255,255,255,0.4);display:block;margin-top:.3rem">Unggah foto bukti fisik barang (JPG/PNG/WEBP, maks 5MB).</small>
                <input type="hidden" name="action" id="umpActionField">
                <div style="display:flex;gap:.5rem;margin-top:1rem;justify-content:flex-end">
                    <button type="button" class="btn btn-back" onclick="umpCloseModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Bukti & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function umpFilterTab(tab) {
    document.querySelectorAll('.umpTabBtn').forEach(b => b.classList.toggle('btn-primary', b.dataset.tab === tab));
    document.querySelectorAll('.umpTabBtn').forEach(b => b.classList.toggle('btn-back', b.dataset.tab !== tab));
    document.querySelectorAll('.umpLoanRow').forEach(r => {
        r.style.display = (tab === 'semua' || r.dataset.status === tab) ? 'flex' : 'none';
    });
}
function umpOpenModal(id, action, itemName) {
    document.getElementById('umpModalTitle').textContent = action === 'ambil' ? 'Ambil Barang Fisik' : 'Kembalikan Barang Fisik';
    document.getElementById('umpModalDesc').innerHTML = 'Anda akan melakukan proses <strong>' + action + '</strong> untuk barang <strong>' + itemName + '</strong>. Sebagai bukti fisik, harap unggah foto Anda bersama barang tersebut.';
    document.getElementById('umpActionField').value = action;
    document.getElementById('umpFoto').value = '';
    document.getElementById('umpModalForm').action = '/profil/pinjaman/' + id;
    document.getElementById('umpActionModal').style.display = 'flex';
}
function umpCloseModal() {
    document.getElementById('umpActionModal').style.display = 'none';
}
</script>
@endsection
