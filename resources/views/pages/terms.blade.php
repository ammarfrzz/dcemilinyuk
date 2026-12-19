@extends('layouts.app')

@section('content')
    <section class="page-section" id="terms">
        <div class="container">
            <div class="page-inner">
                <a href="{{ route('home') }}" class="page-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Beranda
                </a>

                <header class="page-head">
                    <h1 class="page-head__title">Syarat &amp; <em>Ketentuan</em></h1>
                    <p class="page-head__sub">
                        Ketentuan yang berlaku untuk setiap pemesanan di DcemilinYuk.
                        Dengan memesan, kamu dianggap telah menyetujui poin-poin berikut.
                    </p>
                    <span class="page-head__meta">Terakhir diperbarui: Desember 2026</span>
                </header>

                <div class="terms2">
                    <section class="terms2__section" id="pendahuluan">
                        <h2>1. Pendahuluan</h2>
                        <p>
                            DcemilinYuk adalah platform katalog cemilan dan minuman dari pedagang kecil
                            lokal Indonesia. Setiap pemesanan melalui website ini berarti kamu setuju
                            dengan ketentuan layanan yang tertulis di halaman ini.
                        </p>
                    </section>

                    <section class="terms2__section" id="pemesanan">
                        <h2>2. Pemesanan</h2>
                        <p>
                            Pesanan dianggap diterima setelah data pemesan (nama, nomor WhatsApp/HP, dan
                            alamat pengiriman) dilengkapi serta metode pembayaran dipilih. Admin akan
                            mengonfirmasi pesanan melalui WhatsApp.
                        </p>
                    </section>

                    <section class="terms2__section" id="pembayaran">
                        <h2>3. Pembayaran</h2>
                        <p>
                            Pembayaran dapat dilakukan melalui Transfer Bank, QRIS, atau Bayar di Tempat
                            (COD). Untuk transfer dan QRIS, bukti pembayaran harus dikirim ke admin via
                            WhatsApp sebelum pesanan diproses.
                        </p>
                    </section>

                    <section class="terms2__section" id="pengiriman">
                        <h2>4. Pengiriman</h2>
                        <p>
                            Pesanan akan dikirim ke alamat pengiriman yang kamu cantumkan. Biaya ongkir
                            dan estimasi waktu pengiriman akan dikonfirmasi admin berdasarkan lokasi tujuan.
                        </p>
                    </section>

                    <section class="terms2__section" id="pembatalan">
                        <h2>5. Pembatalan &amp; Pengembalian</h2>
                        <p>
                            Pesanan yang masih dalam status menunggu pembayaran dapat diubah atau
                            dibatalkan. Produk yang telah dikirim tidak dapat dikembalikan kecuali ada
                            kesalahan dari pihak kami.
                        </p>
                    </section>

                    <section class="terms2__section" id="kontak">
                        <h2>6. Kontak</h2>
                        <p>
                            Untuk pertanyaan, keluhan, atau konfirmasi pesanan, hubungi kami via WhatsApp
                            <a href="https://wa.me/6282184445857" target="_blank" rel="noopener">+62 821-8444-5857</a>.
                        </p>
                    </section>
                </div>

                <p class="page-contact">
                    Ada pertanyaan seputar ketentuan ini?
                    <a href="https://wa.me/6282184445857" target="_blank" rel="noopener">Hubungi admin via WhatsApp</a>.
                </p>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
