@extends('layouts.app')

@section('content')
    @include('partials.subpage-bar', ['variant' => 'warm'])

    <section class="section faq-section" id="faq">
        <div class="container">
            <div class="section-header section-header--dynamic" data-text-reveal>
                <span class="section-badge">
                    <i class="fa-solid fa-circle-question"></i> Pertanyaan Umum
                </span>
                <h2 class="heading-lg">
                    <span class="text-line">Semua yang perlu</span>
                    <span class="text-line">kamu ketahui <em>sebelum pesan</em></span>
                </h2>
                <p class="text-body">
                    Kumpulan jawaban atas pertanyaan yang paling sering diajukan pelanggan.
                    Klik tiap pertanyaan untuk melihat jawabannya.
                </p>
            </div>

            <div class="faq-list" data-stagger-reveal data-reveal-target=".faq-item">
                <details class="faq-item" open>
                    <summary>
                        <span class="faq-item__num">01</span>
                        <h3 class="faq-item__question">Bagaimana cara memesan di DcemilinYuk?</h3>
                        <span class="faq-item__icon-wrap"><i class="fa-solid fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-item__answer">
                        Pilih menu favoritmu, tekan <strong>Pesan Sekarang</strong>, isi data &amp; alamat pengiriman,
                        lalu pilih metode pembayaran (Transfer Bank, QRIS, atau COD). Admin akan mengonfirmasi
                        pesanan melalui WhatsApp.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        <span class="faq-item__num">02</span>
                        <h3 class="faq-item__question">Metode pembayaran apa saja yang tersedia?</h3>
                        <span class="faq-item__icon-wrap"><i class="fa-solid fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-item__answer">
                        Kami menerima <strong>Transfer Bank</strong>, <strong>QRIS</strong>, dan
                        <strong>Bayar di Tempat (COD)</strong>. Pilih yang paling nyaman untukmu pada halaman pembayaran.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        <span class="faq-item__num">03</span>
                        <h3 class="faq-item__question">Apakah ada biaya ongkos kirim?</h3>
                        <span class="faq-item__icon-wrap"><i class="fa-solid fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-item__answer">
                        Ya, biaya ongkir dihitung berdasarkan lokasi pengiriman dan ditampilkan sebelum kamu
                        menyelesaikan pesanan. Ada juga ambang pembelian gratis ongkir sesuai pengaturan toko.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        <span class="faq-item__num">04</span>
                        <h3 class="faq-item__question">Berapa lama pesanan sampai ke tempat saya?</h3>
                        <span class="faq-item__icon-wrap"><i class="fa-solid fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-item__answer">
                        Waktu pengiriman tergantung lokasi dan kurir. Estimasi waktu akan dikonfirmasi admin
                        melalui WhatsApp setelah pesanan diproses.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        <span class="faq-item__num">05</span>
                        <h3 class="faq-item__question">Bagaimana cara konfirmasi pembayaran transfer / QRIS?</h3>
                        <span class="faq-item__icon-wrap"><i class="fa-solid fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-item__answer">
                        Setelah transfer atau scan QRIS, kirim bukti pembayaran ke admin kami via WhatsApp
                        (<a href="https://wa.me/6282184445857" target="_blank" rel="noopener">+62 821-8444-5857</a>)
                        agar pesanan segera diproses.
                    </div>
                </details>

                <details class="faq-item">
                    <summary>
                        <span class="faq-item__num">06</span>
                        <h3 class="faq-item__question">Bisakah mengubah atau membatalkan pesanan?</h3>
                        <span class="faq-item__icon-wrap"><i class="fa-solid fa-chevron-down"></i></span>
                    </summary>
                    <div class="faq-item__answer">
                        Pesanan yang masih dalam status menunggu pembayaran bisa diubah atau dibatalkan.
                        Silakan hubungi admin kami via WhatsApp secepatnya untuk diproses.
                    </div>
                </details>
            </div>

            <div class="faq-cta">
                <div class="faq-cta__card">
                    <span class="faq-cta__icon"><i class="fa-brands fa-whatsapp"></i></span>
                    <div class="faq-cta__text">
                        <strong>Masih ada pertanyaan?</strong>
                        <span>Chat langsung admin kami untuk konfirmasi cepat.</span>
                    </div>
                    <a href="https://wa.me/6282184445857" target="_blank" rel="noopener" class="btn-primary">
                        <span>Kirim WhatsApp</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
