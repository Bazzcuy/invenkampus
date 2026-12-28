@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="login-wrapper">
        <div class="auth-card animate-in">
            <h2 id="authTitle">Masuk</h2>
            <p class="subtitle" id="authSubtitle">Masuk ke akun InvenKampus Anda</p>

            @if(session('error'))
                <div class="error-msg">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="error-msg">{{ $errors->first() }}</div>
            @endif

            <form method="post" action="{{ route('login.store') }}" id="authForm" onsubmit="return checkPasswords()">
                @csrf
                <div class="form-group" id="nameGroup" style="display:none">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Masukkan nama lengkap" value="{{ old('name') }}">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required minlength="6">
                </div>
                <div class="form-group" id="confirmGroup" style="display:none">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Ulangi password" minlength="6">
                </div>
                <button type="submit" class="auth-submit" id="authSubmitBtn">Masuk</button>
            </form>

            <div class="auth-switch" id="authSwitch">
                Belum punya akun? <a onclick="toggleRegister()">Daftar</a>
            </div>
        </div>
    </div>
</div>

<script>
let isRegister = false;
function toggleRegister() {
    isRegister = !isRegister;
    const form = document.getElementById('authForm');
    document.getElementById('authTitle').textContent = isRegister ? 'Daftar Akun' : 'Masuk';
    document.getElementById('authSubtitle').textContent = isRegister ? 'Buat akun baru untuk mulai meminjam' : 'Masuk ke akun InvenKampus Anda';
    document.getElementById('nameGroup').style.display = isRegister ? 'block' : 'none';
    document.getElementById('confirmGroup').style.display = isRegister ? 'block' : 'none';
    form.querySelector('[name=name]').required = isRegister;
    document.getElementById('confirmPassword').required = isRegister;
    document.getElementById('authSubmitBtn').textContent = isRegister ? 'Daftar' : 'Masuk';
    form.action = isRegister ? "{{ route('register.store') }}" : "{{ route('login.store') }}";
    document.getElementById('authSwitch').innerHTML = isRegister
        ? 'Sudah punya akun? <a onclick="toggleRegister()">Masuk</a>'
        : 'Belum punya akun? <a onclick="toggleRegister()">Daftar</a>';
}
function checkPasswords() {
    if (isRegister) {
        const pw = document.querySelector('[name=password]').value;
        const confirm = document.getElementById('confirmPassword').value;
        if (pw !== confirm) {
            alert('Password dan Konfirmasi Password tidak cocok!');
            return false;
        }
    }
    return true;
}
</script>
@endsection
