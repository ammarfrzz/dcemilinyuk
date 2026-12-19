{{-- Navbar horizontal: fokus pemesanan & katalog + dropdown info yang rapi --}}
@php
    $isMoreActive = request()->routeIs('about', 'why-us', 'gallery', 'faq', 'terms');
@endphp
@inject('cartService', 'App\Support\Cart')
@php $cartCount = $cartService->count(); @endphp

<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="{{ route('home') }}#hero" class="navbar-brand" data-scroll-to="hero">
            <img src="{{ asset('favicon.svg') }}" alt="{{ \App\Models\Setting::get('brand_name', config('dcemilinyuk.brand')) }} logo"
                 class="navbar-brand__logo" width="32" height="32">
            <span>{{ \App\Models\Setting::get('brand_name', config('dcemilinyuk.brand')) }}</span>
        </a>

        <div class="nav-links" id="nav-links">
            <a href="{{ route('home') }}#hero" data-scroll-to="hero" data-section="hero">Beranda</a>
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

                    <a href="{{ route('gallery') }}"
                       class="nav-dropdown__item {{ request()->routeIs('gallery') ? 'is-current' : '' }}"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-images"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>Galeri</strong>
                            <small>Foto sajian &amp; menu</small>
                        </span>
                    </a>

                    <a href="{{ route('faq') }}"
                       class="nav-dropdown__item {{ request()->routeIs('faq') ? 'is-current' : '' }}"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-circle-question"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>FAQ</strong>
                            <small>Pertanyaan umum pemesanan</small>
                        </span>
                    </a>

                    <a href="{{ route('terms') }}"
                       class="nav-dropdown__item {{ request()->routeIs('terms') ? 'is-current' : '' }}"
                       role="menuitem">
                        <span class="nav-dropdown__icon"><i class="fa-solid fa-file-contract"></i></span>
                        <span class="nav-dropdown__text">
                            <strong>Ketentuan Layanan</strong>
                            <small>Syarat &amp; ketentuan toko</small>
                        </span>
                    </a>
                </div>
            </div>
        </div>

        <div class="nav-actions">
            @unless (request()->routeIs('cart.index'))
                <button type="button" class="nav-cart-btn js-open-cart" aria-label="Buka keranjang belanja">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="nav-cart-btn__label">Keranjang</span>
                    <span class="nav-cart-btn__badge js-cart-count {{ $cartCount > 0 ? '' : 'is-empty' }}">{{ $cartCount }}</span>
                </button>
            @endunless

            <div class="mobile-toggle" id="mobile-toggle" role="button" aria-label="Menu">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>
</nav>

<div class="mobile-menu" id="mobile-menu">
    <a href="{{ route('home') }}#hero" data-scroll-to="hero" data-section="hero">Beranda</a>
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
            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active' : '' }}">
                <i class="fa-solid fa-images"></i> Galeri
            </a>
            <a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-question"></i> FAQ
            </a>
            <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'active' : '' }}">
                <i class="fa-solid fa-file-contract"></i> Ketentuan Layanan
            </a>
        </div>
    </div>
</div>
