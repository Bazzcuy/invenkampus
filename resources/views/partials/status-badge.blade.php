@php
    $map = ['tersedia'=>'status-tersedia','dipinjam'=>'status-dipinjam','rusak'=>'status-rusak','maintenance'=>'status-rusak','reserved'=>'status-dipinjam','disetujui'=>'status-tersedia','ditolak'=>'status-rusak','dibatalkan_otomatis'=>'status-rusak','dikembalikan'=>'status-tersedia'];
    $cls = $map[$status] ?? 'status-dipinjam';
    $labels = ['reserved'=>'Menunggu Persetujuan','disetujui'=>'Siap Diambil','dibatalkan_otomatis'=>'Batal Otomatis','ditolak'=>'Ditolak'];
    $label = $labels[$status] ?? ucfirst($status ?? '');
@endphp
<span class="item-status {{ $cls }}">{{ $label }}</span>
