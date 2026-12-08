{{-- Bar navigasi kembali ke halaman utama untuk sub-halaman (Tentang / Kenapa Kami) --}}
<div class="subpage-bar">
    <div class="container subpage-bar__inner">
        <a href="{{ route('home') }}" class="subpage-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Beranda</span>
        </a>

        <a href="{{ route('home') }}#products" class="btn-primary btn-sm">
            <i class="fa-solid fa-bag-shopping"></i>
            <span>Lihat Produk &amp; Pesan</span>
        </a>
    </div>
</div>
