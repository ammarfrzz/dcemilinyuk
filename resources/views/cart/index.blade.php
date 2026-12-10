@extends('layouts.app')

@section('content')
<div class="checkout-page cart-page">
    <div class="container checkout-container">

        <div class="checkout-top-bar">
            <a href="{{ route('menu') }}" class="btn-checkout-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Lanjut Pilih Menu</span>
            </a>
        </div>

        <div class="cart-page__header">
            <div>
                <div class="section-label">Keranjang</div>
                <h1 class="cart-page__title">Keranjang <em>Belanja</em></h1>
                <p class="cart-page__desc">
                    Semua menu pilihanmu ada di sini. Periksa jumlahnya, lengkapi data pengiriman,
                    lalu selesaikan pembayaran sekali saja.
                </p>
            </div>
            <button type="button" class="btn-text-edit js-open-cart">
                <i class="fa-solid fa-pen-to-square"></i> Ubah Jumlah
            </button>
        </div>

        @if (session('error'))
            <div class="alert-success-banner alert-error-banner">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (empty($items))
            <div class="cart-empty-card">
                <div class="cart-drawer__empty-icon"><i class="fa-solid fa-basket-shopping"></i></div>
                <h2>Keranjangmu masih kosong</h2>
                <p>Yuk pilih cemilan dan minuman favoritmu dulu, lalu klik tombol keranjang di kartu menu.</p>
                <a href="{{ route('menu') }}" class="btn-primary">
                    <span>Mulai Pilih Menu</span>
                    <i class="fa-solid fa-utensils"></i>
                </a>
            </div>
        @else
            <form action="{{ route('checkout.cart') }}" method="POST" class="cart-form">
                @csrf

                <div class="checkout-grid">
                    <div class="checkout-main">
                        {{-- Daftar menu di keranjang --}}
                        <div class="checkout-card">
                            <div class="checkout-card__header">
                                <div class="checkout-card__title-wrap">
                                    <i class="fa-solid fa-basket-shopping checkout-card__icon"></i>
                                    <div>
                                        <h3 class="checkout-card__title">Menu Pilihanmu</h3>
                                        <p class="checkout-card__desc">{{ $totalQuantity }} item dari {{ count($items) }} menu.</p>
                                    </div>
                                </div>
                                <button type="button" class="btn-text-edit js-open-cart">
                                    <i class="fa-solid fa-pen-to-square"></i> Ubah
                                </button>
                            </div>

                            <div class="cart-page__items">
                                @foreach ($items as $row)
                                    @php $product = $row['product']; @endphp
                                    <div class="cart-page__item">
                                        <div class="cart-page__item-thumb">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                                        </div>
                                        <div class="cart-page__item-info">
                                            <span class="cart-page__item-category">{{ $product->display_category }}</span>
                                            <h4 class="cart-page__item-name">{{ $product->name }}</h4>
                                            <div class="cart-page__item-price">{{ $product->formatted_price }} / porsi</div>
                                        </div>
                                        <div class="cart-page__item-qty">{{ $row['quantity'] }}x</div>
                                        <div class="cart-page__item-subtotal">{{ $row['formatted_subtotal'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Data pemesan & pengiriman --}}
                        <div class="checkout-card">
                            <div class="checkout-card__header">
                                <div class="checkout-card__title-wrap">
                                    <i class="fa-solid fa-truck-fast checkout-card__icon"></i>
                                    <div>
                                        <h3 class="checkout-card__title">Informasi Pengiriman</h3>
                                        <p class="checkout-card__desc">Data penerima dan alamat pengantaran pesananmu.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="order-modal__fields">
                                <div class="form-group-row">
                                    <div class="form-group">
                                        <label for="cartCustomerName" class="form-label">
                                            <i class="fa-solid fa-user"></i> Nama Lengkap <span class="required">*</span>
                                        </label>
                                        <input type="text" name="customer_name" id="cartCustomerName" class="form-control"
                                               placeholder="Contoh: Budi Santoso" value="{{ old('customer_name') }}" required>
                                        @error('customer_name')
                                            <span class="cart-field-error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="cartCustomerPhone" class="form-label">
                                            <i class="fa-solid fa-phone"></i> No. WhatsApp / HP <span class="required">*</span>
                                        </label>
                                        <input type="tel" name="customer_phone" id="cartCustomerPhone" class="form-control"
                                               placeholder="Contoh: 081234567890" value="{{ old('customer_phone') }}" required>
                                        @error('customer_phone')
                                            <span class="cart-field-error">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="cartCustomerEmail" class="form-label">
                                        <i class="fa-solid fa-envelope"></i> Email <span class="optional">(Opsional, untuk nota pesanan)</span>
                                    </label>
                                    <input type="email" name="customer_email" id="cartCustomerEmail" class="form-control"
                                           placeholder="Contoh: budi@gmail.com" value="{{ old('customer_email') }}">
                                    @error('customer_email')
                                        <span class="cart-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="cartShippingAddress" class="form-label">
                                        <i class="fa-solid fa-location-dot"></i> Alamat Pengiriman Lengkap <span class="required">*</span>
                                    </label>
                                    <textarea name="shipping_address" id="cartShippingAddress" rows="3" class="form-control"
                                              placeholder="Tuliskan nama jalan, RT/RW, nomor rumah, kelurahan, kecamatan, dan patokan..." required>{{ old('shipping_address') }}</textarea>
                                    @error('shipping_address')
                                        <span class="cart-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="cartOrderNotes" class="form-label">
                                        <i class="fa-solid fa-note-sticky"></i> Catatan Pesanan <span class="optional">(Opsional)</span>
                                    </label>
                                    <input type="text" name="order_notes" id="cartOrderNotes" class="form-control"
                                           placeholder="Contoh: Sambal dipisah ya min / Pagar hitam seberang masjid"
                                           value="{{ old('order_notes') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-sidebar">
                        <div class="checkout-card checkout-card--summary">
                            <div class="checkout-card__header">
                                <h3 class="checkout-card__title">Ringkasan Keranjang</h3>
                                <span class="order-number-pill">{{ $totalQuantity }} item</span>
                            </div>

                            <div class="price-breakdown">
                                <div class="price-breakdown__row">
                                    <span class="price-breakdown__label">Subtotal Menu</span>
                                    <span class="price-breakdown__val">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="price-breakdown__row">
                                    <span class="price-breakdown__label">Ongkos Kirim</span>
                                    <span class="price-breakdown__val price-breakdown__val--muted">Dihitung di pembayaran</span>
                                </div>
                                <div class="price-breakdown__divider"></div>
                                <div class="price-breakdown__row price-breakdown__row--total">
                                    <div>
                                        <span class="total-title">Total Sementara</span>
                                        <span class="total-subtitle">Belum termasuk ongkir & biaya layanan</span>
                                    </div>
                                    <span class="total-price">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="checkout-submit-wrap">
                                <button type="submit" class="btn-primary btn-checkout-submit">
                                    <span>Lanjut ke Pembayaran</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                                <a href="{{ route('menu') }}" class="btn-checkout-back-secondary">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Tambah Menu Lain</span>
                                </a>
                                <p class="checkout-guarantee-text">
                                    <i class="fa-solid fa-lock"></i> Pesanan dibuat sekali untuk semua menu di keranjang.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection
