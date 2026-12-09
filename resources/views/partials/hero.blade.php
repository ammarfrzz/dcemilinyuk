{{-- Hero: Promotional Banner Carousel with clean imagery --}}
<section class="hero-banner-section" id="hero">
    <span class="hero-banner-section__orb hero-banner-section__orb--warm" aria-hidden="true"></span>
    <span class="hero-banner-section__orb hero-banner-section__orb--cool" aria-hidden="true"></span>
    <span class="hero-banner-section__orb hero-banner-section__orb--mint" aria-hidden="true"></span>
    <span class="hero-banner-section__ring" aria-hidden="true"></span>

    <div class="container hero-banner-container">
        {{-- Banner Carousel Wrapper --}}
        <div class="banner-carousel" id="banner-carousel" data-banner-carousel>
            <div class="banner-carousel__track" id="banner-carousel-track">

                {{-- Slide 1: Risol Mayo & Aneka Gorengan --}}
                <div class="banner-slide banner-slide--active" data-slide-index="0"
                     style="--slide-bg: url('{{ asset('images/hero/hero-slide-1.webp') }}')">
                    <div class="banner-slide__bg"></div>
                    <div class="banner-slide__content">
                        <svg class="banner-scribble banner-scribble--pink" viewBox="0 0 150 70" fill="none" aria-hidden="true">
                            <path d="M5 55C24 8 42 66 62 31s34-25 45 4 20 17 31 2" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                        </svg>
                        <h1 class="banner-title banner-title--display">
                            <span class="banner-title__small">Sensasi</span>
                            <span class="banner-title__big">Renyah <em>Gurih</em></span>
                            <span class="banner-title__script">Risol Mayo &amp; Gorengan</span>
                        </h1>
                        <p class="banner-desc">
                            Kulit renyah keemasan dengan isian smoked beef gurih dan mayones melimpah. Fresh digoreng setiap hari langsung dari pedagang lokal terpercaya!
                        </p>
                    </div>
                </div>

                {{-- Slide 2: Minuman Segar --}}
                <div class="banner-slide" data-slide-index="1"
                     style="--slide-bg: url('{{ asset('images/hero/hero-slide-2.webp') }}')">
                    <div class="banner-slide__bg"></div>
                    <div class="banner-slide__content">
                        <svg class="banner-scribble banner-scribble--lime" viewBox="0 0 90 90" fill="none" aria-hidden="true">
                            <path d="M45 5v80M5 45h80M17 17l56 56M73 17L17 73" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                        <h2 class="banner-title banner-title--modern">
                            <span class="banner-title__top">Es Teh Tarik &amp;</span>
                            <span class="banner-title__block">Kopi Susu</span>
                            <span class="banner-title__block banner-title__block--ghost">Creamy</span>
                        </h2>
                        <p class="banner-desc">
                            Sensasi dingin teh tarik racikan otentik dan kopi susu gula aren yang creamy. Melepas dahaga dan bikin harimu kembali ceria!
                        </p>
                    </div>
                </div>

                {{-- Slide 3: Nasi Uduk & Chicken Katsu --}}
                <div class="banner-slide" data-slide-index="2"
                     style="--slide-bg: url('{{ asset('images/hero/hero-slide-3.webp') }}')">
                    <div class="banner-slide__bg"></div>
                    <div class="banner-slide__content">
                        <svg class="banner-scribble banner-scribble--cyan" viewBox="0 0 110 100" fill="none" aria-hidden="true">
                            <path d="M52 12c30-2 45 22 39 47S60 95 36 85 2 55 16 35 38 13 52 12z" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                        <h2 class="banner-title banner-title--editorial">
                            <span class="banner-title__serif">Nasi Uduk</span>
                            <span class="banner-title__sans">Gurih &amp; Chicken Katsu</span>
                            <span class="banner-title__stroke">Crispy</span>
                        </h2>
                        <p class="banner-desc">
                            Menu hangat yang mengenyangkan untuk sarapan, makan siang, maupun malam. Porsi mantap harga ramah di kantong!
                        </p>
                    </div>
                </div>

                {{-- Slide 4: Bolen Pisang & Donat Kentang --}}
                <div class="banner-slide" data-slide-index="3"
                     style="--slide-bg: url('{{ asset('images/hero/hero-slide-4.webp') }}')">
                    <div class="banner-slide__bg"></div>
                    <div class="banner-slide__content">
                        <svg class="banner-scribble banner-scribble--amber" viewBox="0 0 150 70" fill="none" aria-hidden="true">
                            <path d="M6 20c28 34 55-22 82 6s38 30 56 6" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                        </svg>
                        <h2 class="banner-title banner-title--outline">
                            <span class="banner-title__twist">Bolen Pisang</span>
                            <span class="banner-title__stroke">Renyah</span>
                            <span class="banner-title__serif">&amp; Donat Kentang Lembut</span>
                        </h2>
                        <p class="banner-desc">
                            Pastry homemade renyah berpadu pisang manis, coklat, dan keju melimpah. Camilan manis istimewa favorit seluruh keluarga!
                        </p>
                    </div>
                </div>

            </div>

            {{-- Navigation Buttons (Takapedia Floating Style) --}}
            <button type="button" class="banner-nav-btn banner-nav-btn--prev" id="banner-prev" aria-label="Slide sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="banner-nav-btn banner-nav-btn--next" id="banner-next" aria-label="Slide berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>
