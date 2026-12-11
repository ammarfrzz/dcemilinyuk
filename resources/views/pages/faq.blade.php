@extends('layouts.app')

@section('content')
    <section class="page-section" id="faq">
        <div class="container">
            <div class="page-inner">
                <a href="{{ route('home') }}" class="page-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Beranda
                </a>

                <header class="page-head">
                    <h1 class="page-head__title">Pertanyaan <em>Umum</em></h1>
                    <p class="page-head__sub">
                        Hal-hal yang paling sering ditanyakan sebelum memesan di DcemilinYuk.
                        Klik tiap pertanyaan untuk melihat jawabannya.
                    </p>
                </header>

                <div class="faq2">
                    <details class="faq2__item" open>
                        <summary>
                            <span class="faq2__q">Bagaimana cara memesan?</span>
                            <span class="faq2__ind" aria-hidden="true"></span>
                        </summary>
                        <div class="faq2__a">
                            Pilih menu favoritmu, tekan <strong>Pesan Sekarang</strong>, isi data &amp; alamat
                            pengiriman, lalu pilih metode pembayaran (Transfer Bank, QRIS, atau COD).
                            Admin akan mengonfirmasi pesanan melalui WhatsApp.
                        </div>
                    </details>

                    <details class="faq2__item">
                        <summary>
                            <span class="faq2__q">Metode pembayaran apa saja yang tersedia?</span>
                            <span class="faq2__ind" aria-hidden="true"></span>
                        </summary>
                        <div class="faq2__a">
                            Kami menerima <strong>Transfer Bank</strong>, <strong>QRIS</strong>, dan
                            <strong>Bayar di Tempat (COD)</strong>. Pilih yang paling nyaman untukmu pada
                            halaman pembayaran.
                        </div>
                    </details>

                    <details class="faq2__item">
                        <summary>
                            <span class="faq2__q">Apakah ada biaya ongkos kirim?</span>
                            <span class="faq2__ind" aria-hidden="true"></span>
                        </summary>
                        <div class="faq2__a">
                            Ya, biaya ongkir dihitung berdasarkan lokasi pengiriman dan ditampilkan sebelum
                            kamu menyelesaikan pesanan. Ada juga ambang pembelian gratis ongkir sesuai
                            pengaturan toko.
                        </div>
                    </details>

                    <details class="faq2__item">
                        <summary>
                            <span class="faq2__q">Berapa lama pesanan sampai ke tempat saya?</span>
                            <span class="faq2__ind" aria-hidden="true"></span>
                        </summary>
                        <div class="faq2__a">
                            Waktu pengiriman tergantung lokasi dan kurir. Estimasi waktu akan dikonfirmasi
                            admin melalui WhatsApp setelah pesanan diproses.
                        </div>
                    </details>

                    <details class="faq2__item">
                        <summary>
                            <span class="faq2__q">Bagaimana cara konfirmasi pembayaran transfer / QRIS?</span>
                            <span class="faq2__ind" aria-hidden="true"></span>
                        </summary>
                        <div class="faq2__a">
                            Setelah transfer atau scan QRIS, kirim bukti pembayaran ke admin kami via WhatsApp
                            (<a href="https://wa.me/6282184445857" target="_blank" rel="noopener">+62 821-8444-5857</a>)
                            agar pesanan segera diproses.
                        </div>
                    </details>

                    <details class="faq2__item">
                        <summary>
                            <span class="faq2__q">Bisakah mengubah atau membatalkan pesanan?</span>
                            <span class="faq2__ind" aria-hidden="true"></span>
                        </summary>
                        <div class="faq2__a">
                            Pesanan yang masih dalam status menunggu pembayaran bisa diubah atau dibatalkan.
                            Silakan hubungi admin kami via WhatsApp secepatnya untuk diproses.
                        </div>
                    </details>
                </div>

                <p class="page-contact">
                    Masih ada pertanyaan?
                    <a href="https://wa.me/6282184445857" target="_blank" rel="noopener">Chat admin via WhatsApp</a>.
                </p>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
