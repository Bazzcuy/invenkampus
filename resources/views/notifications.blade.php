@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content page-content-narrow">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
            <a href="{{ route('profile') }}" class="btn btn-back animate-in">← Kembali</a>
            @if($notifications->contains(fn($n) => !$n->is_read))
                <form method="post" action="{{ route('notifications.read') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary animate-in" style="padding:.4rem 1rem;font-size:.85rem;display:inline-flex;align-items:center;gap:6px">
                        <i class="bi bi-check2"></i> Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>
        <h2 class="animate-in" style="font-weight:800;margin-bottom:1.5rem;display:flex;align-items:center;gap:10px">
            <i class="bi bi-bell" style="color:#4A86E8"></i> Notifikasi
        </h2>

        @php($iconMap = ['info'=>['bi-info-circle','#3b82f6'],'sukses'=>['bi-check-circle','#10b981'],'peringatan'=>['bi-exclamation-triangle','#f59e0b'],'ditolak'=>['bi-x-circle','#ef4444']])
        @if($notifications->isEmpty())
            <div class="empty-state animate-in">
                <div style="display:flex;justify-content:center;margin-bottom:1rem;color:rgba(255,255,255,0.3)"><i class="bi bi-bell-slash" style="font-size:4rem"></i></div>
                <p>Belum ada notifikasi</p>
            </div>
        @else
            @foreach($notifications as $n)
                @php($icon = $iconMap[$n->type] ?? $iconMap['info'])
                <div class="content-card animate-in" style="margin-bottom:.8rem;padding:1rem 1.2rem;opacity:{{ $n->is_read ? '0.6' : '1' }};border-left:{{ $n->is_read ? 'none' : '3px solid #4A86E8' }}">
                    <div style="display:flex;gap:1rem;align-items:flex-start">
                        <div style="margin-top:2px"><i class="bi {{ $icon[0] }}" style="color:{{ $icon[1] }};font-size:1.4rem"></i></div>
                        <div style="flex:1">
                            <div style="font-weight:700;margin-bottom:.2rem">{{ $n->title }}</div>
                            <div style="font-size:.9rem;color:rgba(255,255,255,0.6);line-height:1.5">{{ $n->message }}</div>
                            <div style="font-size:.75rem;color:rgba(255,255,255,0.3);margin-top:.4rem">{{ $n->created_at->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
