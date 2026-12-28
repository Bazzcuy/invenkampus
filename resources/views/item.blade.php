@extends('layouts.app')
@section('content')
<div class="page-bg">
    <div class="page-content">
        <a href="{{ route('items.index') }}" class="btn btn-back animate-in" style="margin-bottom:1.5rem">← Kembali ke Daftar Barang</a>

        <div class="content-card animate-in">
            <div class="detail-container">
                <img src="{{ $item->image ?: '/foto/invenkampus-bg.png' }}" alt="{{ $item->name }}" class="detail-image">
                <div class="detail-info">
                    <h2>{{ $item->name }}</h2>
                    <div class="info-row"><span class="info-label">Kode</span><span>{{ $item->code }}</span></div>
                    <div class="info-row"><span class="info-label">Jenis</span><span>{{ $item->category }}</span></div>
                    <div class="info-row"><span class="info-label">Tipe</span><span>{{ $item->type ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Kondisi</span><span>{{ $item->condition }}</span></div>
                    <div class="info-row"><span class="info-label">Status</span>@include('partials.status-badge', ['status' => $item->status])</div>
                    <div class="info-row"><span class="info-label">Jumlah</span><span>{{ $item->quantity }}</span></div>
                    @if($item->description)
                        <div style="margin-top:1rem;color:rgba(255,255,255,0.7);font-size:.95rem;line-height:1.6">{{ $item->description }}</div>
                    @endif

                    @if($item->status === 'tersedia')
                        <a href="{{ route('loans.create', $item) }}" class="btn btn-success" style="margin-top:1.5rem;display:inline-flex;align-items:center;gap:8px">
                            <i class="bi bi-check-circle"></i> Ajukan Peminjaman
                        </a>
                    @endif

                    @if($bookings->isNotEmpty())
                        <div class="calendar" id="availabilityCalendar" data-bookings='@json($bookings->map(fn($b) => ["start" => $b->borrowed_at->toDateString(), "end" => $b->due_at->toDateString()]))'></div>
                    @else
                        <div style="margin-top:1.5rem;font-size:.85rem;color:rgba(255,255,255,0.6);display:flex;align-items:center;gap:8px">
                            <i class="bi bi-calendar3"></i> Belum ada jadwal peminjaman
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @include('partials.footer')
</div>

<script>
(function () {
    const el = document.getElementById('availabilityCalendar');
    if (!el) return;
    const bookings = JSON.parse(el.dataset.bookings).map(b => ({ start: new Date(b.start), end: new Date(b.end) }));
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    let current = new Date();

    function isBooked(date) {
        return bookings.some(b => date >= b.start && date <= b.end);
    }

    function render() {
        const year = current.getFullYear(), month = current.getMonth();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const firstDay = new Date(year, month, 1).getDay();
        const today = new Date();
        let html = '<div class="calendar-header">'
            + '<button type="button" onclick="umpCalPrev()" style="background:transparent;border:none;color:white;cursor:pointer">‹</button>'
            + '<h4>' + monthNames[month] + ' ' + year + '</h4>'
            + '<button type="button" onclick="umpCalNext()" style="background:transparent;border:none;color:white;cursor:pointer">›</button>'
            + '</div><div class="calendar-grid">';
        ['Min','Sen','Sel','Rab','Kam','Jum','Sab'].forEach(d => html += '<div class="day-header">' + d + '</div>');
        for (let i = 0; i < firstDay; i++) html += '<div class="day empty"></div>';
        for (let d = 1; d <= daysInMonth; d++) {
            const date = new Date(year, month, d);
            const isToday = today.getFullYear() === year && today.getMonth() === month && today.getDate() === d;
            html += '<div class="day' + (isBooked(date) ? ' booked' : '') + (isToday ? ' today' : '') + '">' + d + '</div>';
        }
        html += '</div><p style="font-size:.75rem;color:rgba(255,255,255,0.6);margin-top:.5rem;display:flex;gap:1rem;align-items:center">'
            + '<span style="display:flex;align-items:center;gap:.3rem"><span style="width:14px;height:14px;background:#ffd54f;display:inline-block"></span> Sudah dibooking</span>'
            + '<span style="display:flex;align-items:center;gap:.3rem"><span style="width:14px;height:14px;border:1px solid #4A86E8;display:inline-block"></span> Hari ini</span>'
            + '</p>';
        el.innerHTML = html;
    }

    window.umpCalPrev = function () { current = new Date(current.getFullYear(), current.getMonth() - 1, 1); render(); };
    window.umpCalNext = function () { current = new Date(current.getFullYear(), current.getMonth() + 1, 1); render(); };
    render();
})();
</script>
@endsection
