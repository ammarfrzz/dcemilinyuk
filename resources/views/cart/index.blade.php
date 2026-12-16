@extends('layouts.app')

@section('content')
<div class="checkout-page cart-page cart-page--no-navbar">
    <div class="container checkout-container">

        <div class="checkout-top-bar">
            <a href="{{ session('buy_now_back', route('menu')) }}" class="btn-checkout-back">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="cart-page__header">
            <div>
                <h1 class="cart-page__title">Keranjang <em>Belanja</em></h1>
                <p class="cart-page__desc">
                    Semua menu pilihanmu ada di sini. Periksa jumlahnya, lengkapi data pengiriman,
                    lalu selesaikan pembayaran sekali saja.
                </p>
            </div>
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

                        {{-- Pilih Metode Pembayaran --}}
                        <div class="checkout-card">
                            <div class="checkout-card__header">
                                <div class="checkout-card__title-wrap">
                                    <i class="fa-solid fa-credit-card checkout-card__icon"></i>
                                    <div>
                                        <h3 class="checkout-card__title">Metode Pembayaran</h3>
                                        <p class="checkout-card__desc">Pilih cara pembayaran yang paling mudah untukmu.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="payment-options">
                                {{-- Transfer Bank --}}
                                <label class="payment-option-card payment-option-card--active" for="cartMethodBank">
                                    <div class="payment-option-card__radio">
                                        <input type="radio" name="payment_method" id="cartMethodBank" value="bca" checked>
                                        <span class="custom-radio"></span>
                                    </div>
                                    <div class="payment-option-card__content">
                                        <div class="payment-option-card__head">
                                            <div class="payment-option-card__title">
                                                <i class="fa-solid fa-building-columns text-primary"></i>
                                                <span>Transfer Bank</span>
                                            </div>
                                        </div>
                                        <p class="payment-option-card__desc">
                                            Transfer ke rekening resmi toko via ATM, Mobile Banking, atau Internet Banking.
                                        </p>

                                        <div class="bank-suboptions">
                                            <div class="bank-tabs">
                                                <button type="button" class="bank-tab bank-tab--active" data-bank="bca">BCA</button>
                                                <button type="button" class="bank-tab" data-bank="mandiri">Mandiri</button>
                                                <button type="button" class="bank-tab" data-bank="bri">BRI</button>
                                            </div>

                                            @foreach ($bankAccounts as $key => $bank)
                                                <div class="bank-detail-box {{ $loop->first ? 'bank-detail-box--active' : '' }}"
                                                     id="cart-bank-box-{{ $key }}">
                                                    <div class="bank-detail-row">
                                                        <div>
                                                            <div class="bank-name">{{ $bank['name'] }}</div>
                                                            <div class="account-num">{{ $bank['account_number'] }}</div>
                                                            <div class="account-holder">a.n. <strong>{{ $bank['account_holder'] }}</strong></div>
                                                        </div>
                                                        <button type="button" class="btn-copy-acc"
                                                                data-clipboard="{{ $bank['account_number'] }}">
                                                            <i class="fa-regular fa-copy"></i> Salin
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </label>

                                {{-- QRIS --}}
                                <label class="payment-option-card" for="cartMethodQris">
                                    <div class="payment-option-card__radio">
                                        <input type="radio" name="payment_method" id="cartMethodQris" value="qris">
                                        <span class="custom-radio"></span>
                                    </div>
                                    <div class="payment-option-card__content">
                                        <div class="payment-option-card__head">
                                            <div class="payment-option-card__title">
                                                <i class="fa-solid fa-qrcode text-accent"></i>
                                                <span>QRIS (E-Wallet &amp; M-Banking)</span>
                                            </div>
                                        </div>
                                        <p class="payment-option-card__desc">
                                            Scan QRIS dengan GoPay, OVO, Dana, ShopeePay, atau aplikasi m-Banking apa pun.
                                        </p>
                                    </div>
                                </label>

                                {{-- COD --}}
                                @if (\App\Models\Setting::bool('cod_enabled', true))
                                    <label class="payment-option-card" for="cartMethodCod">
                                        <div class="payment-option-card__radio">
                                            <input type="radio" name="payment_method" id="cartMethodCod" value="cod">
                                            <span class="custom-radio"></span>
                                        </div>
                                        <div class="payment-option-card__content">
                                            <div class="payment-option-card__head">
                                                <div class="payment-option-card__title">
                                                    <i class="fa-solid fa-hand-holding-dollar text-warning"></i>
                                                    <span>Cash on Delivery (COD)</span>
                                                </div>
                                            </div>
                                            <p class="payment-option-card__desc">
                                                Bayar tunai langsung ke kurir saat pesanan tiba di depan pintu.
                                            </p>
                                        </div>
                                    </label>
                                @endif
                            </div>

                            @error('payment_method')
                                <span class="cart-field-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="checkout-sidebar">
                        <div class="checkout-card checkout-card--summary">
                            <div class="checkout-card__header">
                                <h3 class="checkout-card__title">Ringkasan Keranjang</h3>
                            </div>

                            <div class="price-breakdown">
                                <div class="price-breakdown__row">
                                    <span class="price-breakdown__label">Subtotal Menu</span>
                                    <span class="price-breakdown__val">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="price-breakdown__row">
                                    <span class="price-breakdown__label">Ongkos Kirim</span>
                                    <span class="price-breakdown__val">Gratis</span>
                                </div>
                                <div class="price-breakdown__divider"></div>
                                <div class="price-breakdown__row price-breakdown__row--total">
                                    <div>
                                        <span class="total-title">Total Akhir</span>
                                    </div>
                                    <span class="total-price">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="checkout-submit-wrap">
                                <button type="submit" class="btn-primary btn-checkout-submit">
                                    <span>Lanjut ke Pembayaran</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                                <p class="checkout-guarantee-text">
                                    <i class="fa-solid fa-lock"></i> Pastikan data pemesan dan alamat pengiriman sudah benar sebelum melanjutkan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>

{{-- Popup Konfirmasi Sebelum Lanjut --}}
<div class="confirm-backdrop" id="orderConfirm" aria-hidden="true">
    <div class="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="orderConfirmTitle">
        <div class="confirm-dialog__brand">
            <img src="{{ asset('favicon.svg') }}" alt="{{ config('dcemilinyuk.brand') }}" class="confirm-dialog__logo">
            <span>{{ config('dcemilinyuk.brand') }}</span>
        </div>
        <h3 class="confirm-dialog__title" id="orderConfirmTitle">Konfirmasi Pesanan</h3>
        <p class="confirm-dialog__text">
            Pastikan data pemesan, alamat pengiriman, dan metode pembayaran sudah benar.
        </p>

        <div class="confirm-dialog__summary">
            <div><span>Nama</span><strong id="confirmName">-</strong></div>
            <div><span>WhatsApp</span><strong id="confirmPhone">-</strong></div>
            <div id="confirmEmailRow" hidden><span>Email</span><strong id="confirmEmail">-</strong></div>
            <div><span>Metode</span><strong id="confirmMethod">-</strong></div>
            <div id="confirmNotesRow" hidden><span>Catatan</span><strong id="confirmNotes">-</strong></div>
            <div><span>Total</span><strong id="confirmTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></div>
        </div>

        <div class="confirm-dialog__actions">
            <button type="button" class="btn-secondary" id="orderConfirmCancel">Periksa Lagi</button>
            <button type="button" class="btn-primary" id="orderConfirmOk">
                <span>Ya, Lanjutkan</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.cart-form');
    const modal = document.getElementById('orderConfirm');
    if (!form || !modal) return;

    let confirmed = false;

    const nameInput = form.querySelector('[name="customer_name"]');
    const phoneInput = form.querySelector('[name="customer_phone"]');
    const emailInput = form.querySelector('[name="customer_email"]');
    const notesInput = form.querySelector('[name="order_notes"]');
    const cards = form.querySelectorAll('.payment-option-card');
    const radios = form.querySelectorAll('input[name="payment_method"]');
    const bankInput = document.getElementById('cartMethodBank');

    const methodLabels = {
        bca: 'Transfer Bank BCA',
        mandiri: 'Transfer Bank Mandiri',
        bri: 'Transfer Bank BRI',
        qris: 'QRIS',
        cod: 'Cash on Delivery (COD)'
    };

    // Tandai kartu metode pembayaran yang aktif
    radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            cards.forEach(function (card) {
                card.classList.toggle('payment-option-card--active', card.contains(radio));
            });
        });
    });

    // Sub-pilihan bank (BCA / Mandiri / BRI)
    form.querySelectorAll('.bank-tab').forEach(function (tab) {
        tab.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            form.querySelectorAll('.bank-tab').forEach(function (t) {
                t.classList.remove('bank-tab--active');
            });
            tab.classList.add('bank-tab--active');

            if (bankInput) {
                bankInput.value = tab.dataset.bank;
                bankInput.checked = true;
            }

            form.querySelectorAll('.bank-detail-box').forEach(function (box) {
                box.classList.toggle('bank-detail-box--active', box.id === 'cart-bank-box-' + tab.dataset.bank);
            });

            cards.forEach(function (card) {
                card.classList.toggle('payment-option-card--active', card.contains(bankInput));
            });
        });
    });

    // Salin nomor rekening
    form.querySelectorAll('.btn-copy-acc').forEach(function (btn) {
        btn.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const number = btn.dataset.clipboard || '';
            const original = btn.innerHTML;

            function done() {
                btn.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin';
                setTimeout(function () {
                    btn.innerHTML = original;
                }, 1800);
            }

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(number).then(done).catch(done);
            } else {
                done();
            }
        });
    });

    function openModal() {
        const selected = form.querySelector('input[name="payment_method"]:checked');
        const method = selected ? selected.value : 'bca';

        document.getElementById('confirmName').textContent = nameInput ? (nameInput.value.trim() || '-') : '-';
        document.getElementById('confirmPhone').textContent = phoneInput ? (phoneInput.value.trim() || '-') : '-';
        document.getElementById('confirmMethod').textContent = methodLabels[method] || 'Transfer Bank';

        const email = emailInput ? emailInput.value.trim() : '';
        const notes = notesInput ? notesInput.value.trim() : '';

        const emailRow = document.getElementById('confirmEmailRow');
        const notesRow = document.getElementById('confirmNotesRow');

        if (emailRow) emailRow.hidden = email === '';
        if (notesRow) notesRow.hidden = notes === '';

        document.getElementById('confirmEmail').textContent = email || '-';
        document.getElementById('confirmNotes').textContent = notes || '-';

        modal.classList.add('confirm-backdrop--open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('confirm-backdrop--open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    form.addEventListener('submit', function (event) {
        if (confirmed) return;

        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        openModal();
    });

    document.getElementById('orderConfirmCancel').addEventListener('click', closeModal);

    document.getElementById('orderConfirmOk').addEventListener('click', function () {
        confirmed = true;
        closeModal();
        form.submit();
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('confirm-backdrop--open')) {
            closeModal();
        }
    });
});
</script>
@endsection
