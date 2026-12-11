@extends('layouts.app')

@section('content')
    @include('partials.subpage-bar', ['variant' => 'warm'])

    <section class="section terms-section" id="terms">
        <div class="container">
            <div class="section-header section-header--dynamic" data-text-reveal>
                <span class="section-badge">
                    <i class="fa-solid fa-file-contract"></i> Syarat &amp; Ketentuan
                </span>
                <h2 class="heading-lg">
                    <span class="text-line">Ketentuan Layanan</span>
                    <span class="text-line">yang berlaku <em>untuk setiap pesanan</em></span>
                </h2>
                <p class="text-body">
                    Silakan baca syarat berikut sebelum memesan di DcemilinYuk.
                    Memesan berarti kamu setuju dengan seluruh ketentuan di bawah ini.
                </p>
            </div>

            <div class="terms-body" data-stagger-reveal data-reveal-target=".terms-card">
                <article class="terms-card">
                    <span class="terms-card__number">01</span>
                    <h3 class="terms-card__title">Pendahuluan</h3>
                    <p class="terms-card__body">
                        DcemilinYuk adalah platform katalog cemilan dan minuman dari pedagang kecil lokal
                        Indonesia. Setiap pemesanan melalui website ini berarti kamu setuju dengan ketentuan layanan ini.
                    </p>
                </article>

                <article class="terms-card">
                    <span class="terms-card__number">02</span>
                    <h3 class="terms-card__title">Pemesanan</h3>
                    <p class="terms-card__body">
                        Pesanan dianggap diterima setelah data pemesan (nama, nomor WhatsApp/HP, dan alamat pengiriman)
                        dilengkapi dan metode pembayaran dipilih. Admin akan mengonfirmasi melalui WhatsApp.
                    </p>
                </article>

                <article class="terms-card">
                    <span class="terms-card__number">03</span>
                    <h3 class="terms-card__title">Pembayaran</h3>
                    <p class="terms-card__body">
                        Pembayaran dapat dilakukan melalui Transfer Bank, QRIS, atau Bayar di Tempat (COD).
                        Untuk transfer dan QRIS, bukti pembayaran harus dikirim ke admin via WhatsApp sebelum pesanan diproses.
                    </p>
                </article>

                <article class="terms-card">
                    <span class="terms-card__number">04</span>
                    <h3 class="terms-card__title">Pengiriman</h3>
                    <p class="terms-card__body">
                        Pesanan dikirim ke alamat pengiriman yang kamu cantumkan. Biaya ongkir dan estimasi waktu
                        pengiriman akan dikonfirmasi admin berdasarkan lokasi tujuan.
                    </p>
                </article>

                <article class="terms-card">
                    <span class="terms-card__number">05</span>
                    <h3 class="terms-card__title">Pembatalan &amp; Pengembalian</h3>
                    <p class="terms-card__body">
                        Pesanan yang masih menunggu pembayaran dapat diubah atau dibatalkan. Produk yang telah
                        dikirim tidak dapat dikembalikan kecuali ada kesalahan dari pihak kami.
                    </p>
                </article>

                <article class="terms-card">
                    <span class="terms-card__number">06</span>
                    <h3 class="terms-card__title">Kontak Admin</h3>
                    <p class="terms-card__body">
                        Untuk pertanyaan, keluhan, atau konfirmasi pesanan, hubungi kami via WhatsApp
                        <a href="https://wa.me/6282184445857" target="_blank" rel="noopener">+62 821-8444-5857</a>.
                    </p>
                </article>
            </div>

            <div class="terms-callout">
                <span class="terms-callout__badge">Butuh bantuan segera?</span>
                <h3>Kontak Admin DcemilinYuk</h3>
                <p>Kami siap membantu kamu dalam proses pemesanan, konfirmasi pembayaran, dan pengiriman.</p>
                <a href="https://wa.me/6282184445857" target="_blank" rel="noopener" class="terms-wa-btn">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Chat WhatsApp Admin</span>
                </a>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
