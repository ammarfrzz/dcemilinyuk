{{-- Bar navigasi kembali ke halaman utama untuk sub-halaman (Menu / Tentang / Kenapa Kami / Galeri) --}}
@php
    $variant = $variant ?? 'default';
    $backHref = $backHref ?? route('home');
    $backLabel = $backLabel ?? 'Kembali ke Beranda';
@endphp
<div class="subpage-bar subpage-bar--{{ $variant }}">
    <div class="container subpage-bar__inner">
        <a href="{{ $backHref }}" class="subpage-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>{{ $backLabel }}</span>
        </a>
    </div>
</div>
