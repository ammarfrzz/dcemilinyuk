{{-- HowToOrder: intro panel navy + timeline langkah modern, tetap dengan tema DcemilinYuk --}}
<section class="section howto-section" id="howto">
    <div class="container">
        <div class="howto-shell">
            <div class="howto-intro">
                <div class="howto-intro__glow" aria-hidden="true"></div>

                <div data-text-reveal>
                    <div class="section-label">Cara Pesan</div>
                    <h2 class="heading-lg howto-intro__title">
                        <span class="text-line">Mudah &amp; Cepat</span>
                        <span class="text-line">Pesan &amp; <em>Bayar</em></span>
                    </h2>
                </div>

                <p class="howto-intro__lead">
                    Nggak perlu install aplikasi. Pilih menu, isi alamat, lalu bayar dengan cara favoritmu —
                    semuanya selesai langsung dari website.
                </p>

                <ul class="howto-perks">
                    <li><i class="fa-solid fa-circle-check"></i> Tanpa aplikasi</li>
                    <li><i class="fa-solid fa-circle-check"></i> Bisa COD</li>
                    <li><i class="fa-solid fa-circle-check"></i> Konfirmasi WhatsApp</li>
                </ul>

                <div class="howto-payments">
                    <span class="howto-payments__label">Pembayaran tersedia</span>
                    <div class="howto-payments__list">
                        <span class="howto-pay"><i class="fa-solid fa-building-columns"></i> Transfer Bank</span>
                        <span class="howto-pay"><i class="fa-solid fa-qrcode"></i> QRIS</span>
                        <span class="howto-pay"><i class="fa-solid fa-money-bill-wave"></i> COD</span>
                    </div>
                </div>

                <a href="#products" data-scroll-to="products" class="btn-primary howto-intro__cta">
                    <span>Mulai Pesan Sekarang</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <ol class="howto-timeline" data-stagger-reveal data-reveal-target=".howto-step">
                <li class="howto-step">
                    <div class="howto-step__marker"><span>01</span></div>
                    <div class="howto-step__card">
                        <div class="howto-step__content">
                            <div class="howto-step__icon"><i class="fa-solid fa-utensils"></i></div>
                            <h3 class="howto-step__title">Pilih Menu Favorit</h3>
                            <p class="howto-step__desc">
                                Jelajahi katalog cemilan dan minuman, lalu tekan
                                <strong>Pesan Sekarang</strong> pada menu pilihanmu.
                            </p>
                        </div>
                        <div class="howto-step__thumb">
                            <img src="{{ asset('images/howto/step-1.webp') }}" alt="Pilih Menu" loading="lazy">
                        </div>
                    </div>
                </li>

                <li class="howto-step">
                    <div class="howto-step__marker"><span>02</span></div>
                    <div class="howto-step__card">
                        <div class="howto-step__content">
                            <div class="howto-step__icon"><i class="fa-solid fa-map-location-dot"></i></div>
                            <h3 class="howto-step__title">Isi Data &amp; Alamat</h3>
                            <p class="howto-step__desc">
                                Lengkapi nama, nomor WhatsApp, dan alamat pengantaran agar
                                kurir kami sampai tepat waktu.
                            </p>
                        </div>
                        <div class="howto-step__thumb">
                            <img src="{{ asset('images/howto/step-2.webp') }}" alt="Isi Data & Alamat" loading="lazy">
                        </div>
                    </div>
                </li>

                <li class="howto-step">
                    <div class="howto-step__marker"><span>03</span></div>
                    <div class="howto-step__card">
                        <div class="howto-step__content">
                            <div class="howto-step__icon"><i class="fa-solid fa-credit-card"></i></div>
                            <h3 class="howto-step__title">Pilih Pembayaran &amp; Nikmati</h3>
                            <p class="howto-step__desc">
                                Review pesanan, lalu bayar via <strong>Transfer Bank, QRIS, atau COD</strong>
                                saat pesanan tiba.
                            </p>
                        </div>
                        <div class="howto-step__thumb">
                            <img src="{{ asset('images/howto/step-3.webp') }}" alt="Pilih Pembayaran" loading="lazy">
                        </div>
                    </div>
                </li>
            </ol>
        </div>
    </div>
</section>
