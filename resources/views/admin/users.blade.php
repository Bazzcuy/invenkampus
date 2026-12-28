@extends('layouts.admin')
@section('admin-title', 'Data Pengguna')
@section('content')
<div style="padding:1.5rem">
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#userModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah User
        </button>
    </div>
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light"><tr><th>#</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($users as $i => $u)
                        <tr>
                            <td>{{ $i + 1 }}</td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->phone ?: '-' }}</td>
                            <td>
                                <form method="post" action="{{ route('admin.users.destroy', $u) }}" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-action"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pengguna</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title fw-bold">Tambah User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                    <div class="mb-3"><label class="form-label fw-bold small">Nama</label><input class="form-control" name="nama" required></div>
                    <div class="mb-3"><label class="form-label fw-bold small">Email</label><input type="email" class="form-control" name="email" required></div>
                    <div class="mb-3"><label class="form-label fw-bold small">Password</label><input type="password" class="form-control" name="password" required minlength="6"></div>
                    <div class="mb-3"><label class="form-label fw-bold small">No. HP</label><input class="form-control" name="no_hp"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
