@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content">
        <h1 class="animate-in" style="font-size:2rem;font-weight:800;margin-bottom:.5rem;display:flex;align-items:center;gap:10px">
            <i class="bi bi-box-seam" style="color:#4A86E8"></i> Daftar Barang Inventaris
        </h1>
        <p class="animate-in" style="color:rgba(255,255,255,0.6);margin-bottom:1.5rem">
            Cari dan telusuri barang inventaris kampus
        </p>

        <form class="search-bar animate-in" method="get" action="{{ route('items.index') }}" style="display:flex;gap:10px;margin-bottom:2rem;flex-wrap:wrap">
            <div style="position:relative;flex:1;min-width:250px">
                <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.5)"></i>
                <input type="text" name="search" placeholder="Cari berdasarkan nama atau kode..." value="{{ request('search') }}"
                    style="width:100%;padding:.8rem 1rem .8rem 2.5rem;border-radius:10px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.1);color:white">
            </div>
            <select name="jenis" style="padding:.8rem;border-radius:10px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.1);color:white">
                <option value="" style="color:#222">Semua Jenis</option>
                @foreach($jenisList as $j)
                    <option value="{{ $j }}" style="color:#222" {{ request('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            <select name="status" style="padding:.8rem;border-radius:10px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.1);color:white">
                <option value="" style="color:#222">Semua Status</option>
                <option value="tersedia" style="color:#222" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="dipinjam" style="color:#222" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="rusak" style="color:#222" {{ request('status') === 'rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
            <button type="submit" class="btn btn-primary" style="padding:.8rem 1.5rem;display:flex;align-items:center;gap:8px">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </form>

        @if($items->isEmpty())
            <div class="empty-state animate-in" style="background:rgba(255,255,255,0.05);border-radius:16px;padding:4rem 2rem;border:1px dashed rgba(255,255,255,0.2)">
                <div style="display:flex;justify-content:center;margin-bottom:1rem;color:rgba(255,255,255,0.4)">
                    <i class="bi bi-box2" style="font-size:4rem"></i>
                </div>
                <p style="font-size:1.2rem;font-weight:600">Barang tidak ditemukan</p>
                <p style="font-size:.9rem;color:rgba(255,255,255,0.5)">Coba ubah kata kunci atau filter pencarian Anda.</p>
            </div>
        @else
            <div class="item-grid">
                @foreach($items as $item)
                    <a href="{{ route('items.show', $item) }}" class="item-card animate-in" style="text-decoration:none;color:white">
                        <img src="{{ $item->image ?: '/foto/invenkampus-bg.png' }}" alt="{{ $item->name }}" class="item-image">
                        <div class="item-title">{{ $item->name }}</div>
                        @include('partials.status-badge', ['status' => $item->status])
                        <span style="font-size:.8rem;color:rgba(255,255,255,0.4)">{{ $item->code }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
    @include('partials.footer')
</div>
@endsection
