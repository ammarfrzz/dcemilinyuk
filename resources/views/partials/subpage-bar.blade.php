{{-- Bar navigasi kembali ke halaman utama untuk sub-halaman (Menu / Tentang / Kenapa Kami / Galeri) --}}
@php $variant = $variant ?? 'default'; @endphp
<div class="subpage-bar subpage-bar--{{ $variant }}">
    <div class="container subpage-bar__inner">
        <a href="{{ route('home') }}" class="subpage-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</div>
