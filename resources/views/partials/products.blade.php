{{-- Products: katalog produk + filter tab kategori + tombol WA.
     Di beranda hanya menampilkan 6 menu (teaser); halaman /menu menampilkan semua dengan grid 4 kolom. --}}
@php $fullCatalog = $fullCatalog ?? false; @endphp

<section class="section products-section {{ $fullCatalog ? 'products-section--full' : '' }}" id="products">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ $fullCatalog ? 'Katalog Lengkap' : 'Pilihan Menu' }}</div>
            <h2 class="heading-lg">
                @if ($fullCatalog)
                    Semua <em>Menu</em> Kami
                @else
                    Menu <em>Pilihan</em> Kami
                @endif
            </h2>
            <p class="text-body">
                @if ($fullCatalog)
                    Jelajahi seluruh menu cemilan dan minuman favoritmu, lalu pesan dan bayar langsung di website!
                @else
                    Rasakan nikmat dari produk kami, lalu buka katalog lengkap untuk lihat semua menunya.
                @endif
            </p>
        </div>

        {{-- Filter tab kategori (Semua + tiap kategori dari DB metadata) --}}
        <div class="product-tabs" id="product-tabs">
            <button class="product-tab product-tab--active" data-filter="all">Semua</button>
            @foreach ($categories as $category)
                <button class="product-tab" data-filter="{{ $category->code }}">{{ $category->name }}</button>
            @endforeach
        </div>

        <div class="products-grid" id="products-grid" @unless ($fullCatalog) data-max-visible="6" @endunless>
            @foreach ($products as $product)
                <div class="product-card" data-category="{{ $product->category }}"
                     @if (! $fullCatalog && $loop->index >= 6) style="display: none" @endif>
                    <div class="product-card__img-wrap">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="product-card__img" loading="lazy">
                    </div>
                    <div class="product-card__body">
                        <div class="product-card__category">{{ $product->display_category }}</div>
                        <h4 class="product-card__name">{{ $product->name }}</h4>
                        <p class="product-card__desc text-body">{{ $product->description }}</p>
                        <div class="product-card__footer">
                            <div class="product-card__price">{{ $product->formatted_price }}</div>
                        </div>
                        <div class="product-card__actions">
                            <button type="button"
                                    class="product-card__cart-btn js-add-to-cart"
                                    data-id="{{ $product->id }}"
                                    aria-label="Tambah {{ $product->name }} ke keranjang"
                                    title="Tambah ke keranjang"
                                    @if ($product->stock <= 0) disabled @endif>
                                <i class="fa-solid fa-cart-plus"></i>
                            </button>
                            <button type="button"
                                    class="btn-primary product-card__btn js-open-order-modal"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-formatted-price="{{ $product->formatted_price }}"
                                    data-image="{{ $product->image_url }}"
                                    data-category="{{ $product->display_category }}">
                                <span>Pesan Sekarang</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @unless ($fullCatalog)
            <div class="products-more">
                <a href="{{ route('menu') }}" class="btn-primary products-more__btn">
                    <span>Lihat Semua Menu</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        @endunless
    </div>
</section>
