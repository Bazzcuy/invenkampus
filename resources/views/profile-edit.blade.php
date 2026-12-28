@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content page-content-narrow">
        <a href="{{ route('profile') }}" class="btn btn-back animate-in" style="margin-bottom:1.5rem">← Kembali</a>
        <div class="content-card animate-in">
            <h2 style="font-weight:800;margin-bottom:1.5rem;display:flex;align-items:center;gap:8px">
                <i class="bi bi-pencil" style="color:#4A86E8"></i> Edit Profil
            </h2>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

            <form method="post" action="{{ route('profile.update') }}">
                @csrf @method('PUT')
                <div class="form-group"><label>Nama</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
                <div class="form-group"><label>No. HP</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                <div class="form-group"><label>Password Baru (kosongkan jika tidak ingin mengubah)</label><input type="password" name="new_password" minlength="6" placeholder="Minimal 6 karakter"></div>
                <div class="form-group"><label>Konfirmasi Password Baru</label><input type="password" name="confirm_password" minlength="6" placeholder="Ulangi password baru"></div>
                <button type="submit" class="btn btn-success" style="width:100%;display:flex;justify-content:center;align-items:center;gap:8px">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
