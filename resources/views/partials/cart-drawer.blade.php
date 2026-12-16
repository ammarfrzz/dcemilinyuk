{{-- Drawer Keranjang Belanja: bisa dibuka dari navbar / tombol tambah menu --}}
<div class="cart-drawer-backdrop" id="cartDrawer" aria-hidden="true" data-lenis-prevent
     data-cart-data-url="{{ route('cart.data') }}"
     data-cart-add-url="{{ route('cart.add') }}"
     data-cart-update-url="{{ route('cart.update') }}"
     data-cart-remove-url="{{ route('cart.remove') }}">
    <aside class="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cartDrawerTitle" data-lenis-prevent>
        <div class="cart-drawer__header">
            <div>
                <h3 class="cart-drawer__title" id="cartDrawerTitle">
                    <i class="fa-solid fa-cart-shopping"></i> Keranjang Belanja
                </h3>
                <p class="cart-drawer__subtitle">Kumpulkan menu favoritmu dulu, bayar sekali di akhir.</p>
            </div>
            <button type="button" class="cart-drawer__close js-close-cart" aria-label="Tutup keranjang">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="cart-drawer__body" data-lenis-prevent>
            <div class="cart-drawer__empty" id="cartDrawerEmpty" hidden>
                <div class="cart-drawer__empty-icon"><i class="fa-solid fa-basket-shopping"></i></div>
                <h4>Keranjang masih kosong</h4>
                <p>Pilih menu favoritmu dan klik tombol keranjang untuk menambahkannya.</p>
            </div>

            <div class="cart-drawer__items" id="cartDrawerItems">
                <div class="cart-drawer__loading">Memuat keranjang…</div>
            </div>
        </div>

        <div class="cart-drawer__footer">
            <div class="cart-drawer__subtotal-row">
                <span>Subtotal</span>
                <strong id="cartDrawerSubtotal">Rp 0</strong>
            </div>
            <p class="cart-drawer__note">Ongkos kirim dan biaya layanan dihitung di langkah pembayaran.</p>
            <a href="{{ route('cart.index') }}"
               class="btn-primary cart-drawer__checkout is-disabled"
               id="cartDrawerCheckout"
               aria-disabled="true"
               tabindex="-1">
                <span>Lanjut</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="{{ route('menu') }}" class="cart-drawer__continue" role="button">Tambah menu lagi</a>
        </div>
    </aside>
</div>

<div class="cart-toast" id="cartToast" role="status" aria-live="polite"></div>
