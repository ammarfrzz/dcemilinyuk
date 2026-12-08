{{-- Navbar horizontal: fokus pemesanan & katalog + dropdown info yang rapi --}}
@php
    $isMoreActive = request()->routeIs('about', 'why-us');
@endphp

<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="{{ route('home') }}#hero" class="navbar-brand" data-scroll-to="hero">
            <span>{{ config('dcemilinyuk.brand') }}</span>
        </a>

        <div class="nav-links" id="nav-links">
            <a href="{{ route('home') }}#hero" data-scroll-to="hero" data-section="hero" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('home') }}#howto" data-scroll-to="howto" data-section="howto">Cara Pesan</a>
            <a href="{{ route('home') }}#categories" data-scroll-to="categories" data-section="categories">Kategori</a>
            <a href="{{ route('home') }}#products" data-scroll-to="products" data-section="products">Produk</a>

            <div class="nav-dropdown" id="nav-dropdown">
                <button type="button"
                        class="nav-dropdown__trigger {{ $isMoreActive ? 'active' : '' }}"
                        data-section="more"
                        aria-expanded="false"
                        aria-haspopup="true">
                    <span>Lainnya</span>
                    <i class="fa-solid fa-chevron-down nav-dropdown__chevron"></i>
                </button>

                <div class="nav-dropdown__menu" role="menu">
                    <a href="{{ route('about') }}"
                       class="nav-dropdown__item {{ request()->routeIs('about') ? 'is-current' : '' }}"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-store"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>Tentang Kami</strong>
                            <small>Cerita &amp; misi DcemilinYuk</small>
                        </span>
                    </a>

                    <a href="{{ route('why-us') }}"
                       class="nav-dropdown__item {{ request()->routeIs('why-us') ? 'is-current' : '' }}"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-award"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>Kenapa Kami</strong>
                            <small>Keunggulan bahan &amp; harga</small>
                        </span>
                    </a>

                    <div class="nav-dropdown__divider"></div>

                    <a href="{{ route('home') }}#gallery"
                       data-scroll-to="gallery"
                       class="nav-dropdown__item"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-images"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>Galeri &amp; Testimoni</strong>
                            <small>Foto sajian &amp; ulasan</small>
                        </span>
                    </a>

                    <a href="{{ route('home') }}#contact"
                       data-scroll-to="contact"
                       class="nav-dropdown__item"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-headset"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>Kontak &amp; Bantuan</strong>
                            <small>Info pemesanan online</small>
                        </span>
                    </a>
                </div>
            </div>

            <span class="nav-indicator" id="nav-indicator"></span>
        </div>

        <div class="nav-actions">
            <a href="{{ route('home') }}#products" data-scroll-to="products" class="btn-primary btn-sm btn-nav-order">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Pesan Sekarang</span>
            </a>

            <div class="mobile-toggle" id="mobile-toggle" role="button" aria-label="Menu">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
</nav>

<div class="mobile-menu" id="mobile-menu">
    <a href="{{ route('home') }}#hero" data-scroll-to="hero" data-section="hero" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
    <a href="{{ route('home') }}#howto" data-scroll-to="howto" data-section="howto">Cara Pesan</a>
    <a href="{{ route('home') }}#categories" data-scroll-to="categories" data-section="categories">Kategori</a>
    <a href="{{ route('home') }}#products" data-scroll-to="products" data-section="products">Produk</a>

    <div class="mobile-dropdown {{ $isMoreActive ? 'is-open' : '' }}" id="mobile-dropdown">
        <button type="button"
                class="mobile-dropdown__trigger {{ $isMoreActive ? 'active' : '' }}"
                aria-expanded="{{ $isMoreActive ? 'true' : 'false' }}">
            <span>Lainnya</span>
            <i class="fa-solid fa-chevron-down mobile-dropdown__chevron"></i>
        </button>

        <div class="mobile-dropdown__panel">
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">
                <i class="fa-solid fa-store"></i> Tentang Kami
            </a>
            <a href="{{ route('why-us') }}" class="{{ request()->routeIs('why-us') ? 'active' : '' }}">
                <i class="fa-solid fa-award"></i> Kenapa Kami
            </a>
            <a href="{{ route('home') }}#gallery" data-scroll-to="gallery">
                <i class="fa-solid fa-images"></i> Galeri &amp; Testimoni
            </a>
            <a href="{{ route('home') }}#contact" data-scroll-to="contact">
                <i class="fa-solid fa-headset"></i> Kontak &amp; Bantuan
            </a>
        </div>
    </div>

    <a href="{{ route('home') }}#products" data-scroll-to="products" style="color: var(--color-accent); font-weight: 700;">
        <i class="fa-solid fa-cart-shopping"></i> Pesan Sekarang
    </a>
</div>
