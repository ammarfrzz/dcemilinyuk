{{-- Kategori & Best Seller: satu section yang langsung menunjukkan menu paling laris di tiap kategori --}}
<section class="section categories-section" id="categories">
    <div class="categories-section__glow" aria-hidden="true"></div>

    <div class="container">
        <div class="category-showcase__header">
            <div class="section-header section-header--left" data-text-reveal>
                <h2 class="heading-lg">
                    <span class="text-line">Pilih Kategori &</span>
                    <span class="text-line">Lihat <em>Juara-nya</em></span>
                </h2>
            </div>
            <p class="text-body category-showcase__lead">
                Setiap kategori punya menu andalannya. Kami rangkum langsung best seller di kategori ini
                supaya kamu nggak perlu bingung memilih.
            </p>
        </div>

        <div class="categories-grid" data-stagger-reveal data-reveal-target=".cat-card">
            @foreach ($categories as $category)
                @php $bestSeller = $categoryBestSellers[$category->code] ?? null; @endphp

                <article class="cat-card cat-card--showcase">
                    <div class="cat-card__body">
                        @if ($bestSeller)
                            <div class="cat-best__label">
                                <span class="cat-best__crown"><i class="fa-solid fa-crown"></i></span>
                                Paling laris di kategori
                            </div>
                        @else
                            <div class="cat-best__label">
                                <span class="cat-best__crown"><i class="fa-solid fa-crown"></i></span>
                                Best seller segera hadir
                            </div>
                        @endif

                        <h3 class="cat-card__name">{{ $category->name }}</h3>

                        @if ($bestSeller)
                            <div class="cat-best">
                                <div class="cat-best__product">
                                    <div class="cat-best__img-wrap">
                                        <img src="{{ $bestSeller->image_url }}"
                                             alt="{{ $bestSeller->name }}" loading="lazy"
                                             class="cat-best__img">
                                    </div>

                                    <div class="cat-best__info">
                                        <h4 class="cat-best__name">{{ $bestSeller->name }}</h4>
                                        <span class="cat-best__price">{{ $bestSeller->formatted_price }}</span>
                                    </div>

                                    <p class="cat-best__desc text-body">{{ $bestSeller->description }}</p>
                                </div>

                                <div class="cat-best__actions">
                                    <button type="button"
                                            class="btn-add-cart-sm btn-add-cart-sm--icon js-add-to-cart"
                                            data-id="{{ $bestSeller->id }}"
                                            aria-label="Tambah {{ $bestSeller->name }} ke keranjang"
                                            title="Tambah ke keranjang"
                                            @if ($bestSeller->stock <= 0) disabled @endif>
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </button>

                                    <button type="button"
                                            class="btn-primary btn-primary--sm js-open-order-modal"
                                            data-id="{{ $bestSeller->id }}"
                                            data-name="{{ $bestSeller->name }}"
                                            data-price="{{ $bestSeller->price }}"
                                            data-formatted-price="{{ $bestSeller->formatted_price }}"
                                            data-image="{{ $bestSeller->image_url }}"
                                            data-category="{{ $category->name }}">
                                        <span>Pesan Best Seller</span>
                                        <i class="fa-solid fa-cart-shopping"></i>
                                    </button>

                                    <button type="button"
                                            class="cat-card__action"
                                            data-category-filter="{{ $category->code }}">
                                        <span>Lihat kategori</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="cat-best cat-best--empty">
                                <p class="cat-best__empty-text">
                                    Menu juara untuk kategori ini sedang disiapkan. Intip pilihan lainnya dulu, yuk.
                                </p>
                                <button type="button"
                                        class="cat-card__action"
                                        data-category-filter="{{ $category->code }}">
                                    <span>Lihat kategori</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
