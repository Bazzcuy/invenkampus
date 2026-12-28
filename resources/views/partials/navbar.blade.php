@php($userId = session('user_id'))
<nav class="main-nav" id="mainNav">
    <a class="logo-container" href="{{ route('home') }}">
        <img src="{{ asset('foto/logo_invenkampus.png') }}" alt="Logo" class="logo-img">
        <span class="logo-text">InvenKampus</span>
    </a>
    <div class="hamburger" role="button" tabindex="0" aria-label="Toggle Menu" onclick="this.classList.toggle('active');document.querySelector('.nav-links').classList.toggle('active')">
        <span></span><span></span><span></span>
    </div>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('home') }}#about">Tentang</a>
        <a href="{{ route('home') }}#contact">Kontak</a>
        <a href="{{ route('items.index') }}" class="{{ request()->routeIs('items.*') ? 'active' : '' }}">Barang</a>
        @if($userId)
            <a href="{{ route('profile') }}"><img src="{{ asset('foto/profile.png') }}" alt="Profile" class="profile-icon"></a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary" style="padding:.4rem 1.2rem;font-size:.85rem">Login</a>
        @endif
    </div>
</nav>
