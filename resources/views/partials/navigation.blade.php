{{-- Navbar horizontal: scroll blur, active underline, mobile menu (port Navigation.tsx) --}}
<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="{{ route('home') }}#hero" class="navbar-brand" data-scroll-to="hero">
            <span>{{ config('dcemilinyuk.brand') }}</span>
        </a>

        <div class="nav-links" id="nav-links">
            <a href="{{ route('home') }}#hero" data-scroll-to="hero" data-section="hero" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('about') }}" data-section="about" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
            <a href="{{ route('why-us') }}" data-section="peel" class="{{ request()->routeIs('why-us') ? 'active' : '' }}">Kenapa Kami</a>
            <a href="{{ route('home') }}#howto" data-scroll-to="howto" data-section="howto">Cara Pesan</a>
            <a href="{{ route('home') }}#categories" data-scroll-to="categories" data-section="categories">Kategori</a>
            <a href="{{ route('home') }}#products" data-scroll-to="products" data-section="products">Produk</a>
            <a href="{{ route('home') }}#gallery" data-scroll-to="gallery" data-section="gallery">Galeri</a>
            <a href="{{ route('home') }}#contact" data-scroll-to="contact" data-section="contact">Kontak</a>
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
    <a href="{{ route('about') }}" data-section="about" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
    <a href="{{ route('why-us') }}" data-section="peel" class="{{ request()->routeIs('why-us') ? 'active' : '' }}">Kenapa Kami</a>
    <a href="{{ route('home') }}#howto" data-scroll-to="howto" data-section="howto">Cara Pesan</a>
    <a href="{{ route('home') }}#categories" data-scroll-to="categories" data-section="categories">Kategori</a>
    <a href="{{ route('home') }}#products" data-scroll-to="products" data-section="products">Produk</a>
    <a href="{{ route('home') }}#gallery" data-scroll-to="gallery" data-section="gallery">Galeri</a>
    <a href="{{ route('home') }}#contact" data-scroll-to="contact" data-section="contact">Kontak</a>
    <a href="{{ route('home') }}#products" data-scroll-to="products" style="color: var(--color-accent); font-weight: 700;">
        <i class="fa-solid fa-cart-shopping"></i> Pesan Sekarang
    </a>
</div>
