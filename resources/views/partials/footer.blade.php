{{-- Footer links (port Footer.tsx) --}}
<footer class="footer">
    <div class="footer-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,64 C180,125 360,5 540,64 C720,123 900,5 1080,64 C1260,123 1350,35 1440,64 L1440,120 L0,120 Z"></path>
        </svg>
    </div>
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">{{ \App\Models\Setting::get('brand_name', config('dcemilinyuk.brand')) }}</div>
                <p class="footer-desc text-body">Katalog cemilan dan minuman terbaik dari pedagang kecil lokal.</p>
            </div>
            <div>
                <h4>Menu</h4>
                <div class="footer-links">
                    <a href="{{ route('home') }}#hero" data-scroll-to="hero">Beranda</a>
                    <a href="{{ route('about') }}">Tentang Kami</a>
                    <a href="{{ route('why-us') }}">Kenapa Kami</a>
                    <a href="{{ route('home') }}#howto" data-scroll-to="howto">Cara Pesan</a>
                </div>
            </div>
            <div>
                <h4>Bantuan</h4>
                <div class="footer-links">
                    <a href="{{ route('home') }}#howto" data-scroll-to="howto">Cara Pesan</a>
                    <a href="https://wa.me/6282184445857" target="_blank" rel="noopener noreferrer">Kontak</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('terms') }}">Ketentuan Layanan</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('brand_name', config('dcemilinyuk.brand')) }} &mdash; Dibuat untuk pedagang lokal Indonesia.</p>
        </div>
    </div>
</footer>
