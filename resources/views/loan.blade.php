@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content page-content-narrow">
        <a href="{{ route('items.show', $item) }}" class="btn btn-back animate-in" style="margin-bottom:1.5rem">← Kembali</a>

        <div class="content-card animate-in">
            <h2 style="font-weight:800;margin-bottom:.5rem;display:flex;align-items:center;gap:10px"><i class="bi bi-clipboard-check"></i> Form Peminjaman</h2>
            <p style="color:rgba(255,255,255,0.5);margin-bottom:1.5rem;font-size:.9rem">
                Barang: <strong>{{ $item->name }}</strong> ({{ $item->code }})
            </p>

            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

            <form method="post" action="{{ route('loans.store', $item) }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>NIM *</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 2201010001">
                    </div>
                    <div class="form-group">
                        <label>NIK</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" placeholder="Nomor Induk Kependudukan">
                    </div>
                    <div class="form-group" style="grid-column:span 2">
                        <label>Nama Lengkap *</label>
                        <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam', $user->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Fakultas</label>
                        <input type="text" name="fakultas" value="{{ old('fakultas') }}" placeholder="Contoh: Teknik">
                    </div>
                    <div class="form-group">
                        <label>Program Studi</label>
                        <input type="text" name="prodi" value="{{ old('prodi') }}" placeholder="Contoh: Informatika">
                    </div>
                    <div class="form-group" style="grid-column:span 2">
                        <label>Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat') }}">
                    </div>
                    <div class="form-group">
                        <label>Tempat, Tanggal Lahir</label>
                        <input type="text" name="ttl" value="{{ old('ttl') }}" placeholder="Contoh: Jakarta, 01 Januari 2000">
                    </div>
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="">Pilih...</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->phone) }}">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pinjam *</label>
                        <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" required min="{{ now()->toDateString() }}">
                    </div>
                    <div class="form-group" style="grid-column:span 2">
                        <label>Tanggal Kembali *</label>
                        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required min="{{ now()->toDateString() }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-success" style="width:100%;margin-top:1rem;display:flex;justify-content:center;align-items:center;gap:8px">
                    <i class="bi bi-check-circle"></i> Ajukan Peminjaman
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
