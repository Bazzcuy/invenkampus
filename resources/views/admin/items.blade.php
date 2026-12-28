@extends('layouts.admin')
@section('admin-title', 'Daftar Barang')
@section('content')
<div style="padding:1.5rem">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#itemModal" onclick="openAdd()">
            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
        </button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Kondisi</th><th>Status</th><th>Jumlah</th><th>Aksi</th></tr></thead>
                <tbody>
                    @php($statusMap = ['tersedia'=>'success','dipinjam'=>'warning','rusak'=>'danger','maintenance'=>'secondary'])
                    @foreach($items as $item)
                        <tr>
                            <td class="fw-bold">{{ $item->code }}</td>
                            <td><div class="d-flex align-items-center gap-2">
                                @if($item->image)<img src="{{ $item->image }}" alt="" style="width:36px;height:36px;border-radius:6px;object-fit:cover">@endif
                                {{ $item->name }}
                            </div></td>
                            <td>{{ $item->category }}</td>
                            <td>{{ $item->condition }}</td>
                            <td><span class="badge bg-{{ $statusMap[$item->status] ?? 'secondary' }}">{{ $item->status }}</span></td>
                            <td>{{ $item->quantity }}</td>
                            <td>
                                <button type="button" class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#itemModal"
                                    onclick='openEdit(@json($item))'><i class="bi bi-pencil"></i></button>
                                <form method="post" action="{{ route('admin.items.destroy', $item) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-action"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="itemModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form method="post" action="{{ route('admin.items.store') }}" enctype="multipart/form-data" id="itemForm">
                @csrf
                <input type="hidden" name="_method" id="itemMethodField" value="">
                <div class="modal-header"><h5 class="modal-title fw-bold" id="itemModalTitle">Tambah Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold small">Kode Barang</label><input class="form-control" name="kode_barang" id="f_kode" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold small">Nama</label><input class="form-control" name="nama" id="f_nama" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold small">Jenis</label><input class="form-control" name="jenis" id="f_jenis" required placeholder="Contoh: Elektronik"></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold small">Tipe</label><input class="form-control" name="tipe" id="f_tipe"></div>
                        <div class="col-12 mb-3"><label class="form-label fw-bold small">Deskripsi</label><textarea class="form-control" name="deskripsi" id="f_deskripsi" rows="2"></textarea></div>
                        <div class="col-md-4 mb-3"><label class="form-label fw-bold small">Kondisi</label><input class="form-control" name="kondisi" id="f_kondisi"></div>
                        <div class="col-md-4 mb-3"><label class="form-label fw-bold small">Status</label>
                            <select class="form-select" name="status" id="f_status">
                                <option value="tersedia">Tersedia</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="rusak">Rusak</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3"><label class="form-label fw-bold small">Jumlah</label><input type="number" class="form-control" name="jumlah" id="f_jumlah" min="0" value="1"></div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold small">Upload Gambar (Kosongkan bila tidak ingin mengubah)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                            <div class="mt-2" id="f_gambar_info"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan</button></div>
            </form>
        </div>
    </div>
</div>

<script>
function openAdd() {
    document.getElementById('itemModalTitle').textContent = 'Tambah Barang';
    document.getElementById('itemForm').action = "{{ route('admin.items.store') }}";
    document.getElementById('itemMethodField').value = '';
    ['kode','nama','jenis','tipe','deskripsi','kondisi'].forEach(k => document.getElementById('f_'+k).value = '');
    document.getElementById('f_status').value = 'tersedia';
    document.getElementById('f_jumlah').value = 1;
    document.getElementById('f_gambar_info').innerHTML = '';
}
function openEdit(item) {
    document.getElementById('itemModalTitle').textContent = 'Edit Barang';
    document.getElementById('itemForm').action = "{{ url('admin/barang') }}/" + item.id;
    document.getElementById('itemMethodField').value = 'PUT';
    document.getElementById('f_kode').value = item.code;
    document.getElementById('f_nama').value = item.name;
    document.getElementById('f_jenis').value = item.category;
    document.getElementById('f_tipe').value = item.type || '';
    document.getElementById('f_deskripsi').value = item.description || '';
    document.getElementById('f_kondisi').value = item.condition;
    document.getElementById('f_status').value = item.status;
    document.getElementById('f_jumlah').value = item.quantity;
    document.getElementById('f_gambar_info').innerHTML = item.image ? '<small class="text-muted">Gambar saat ini: '+item.image+'</small>' : '';
}
</script>
@endsection
