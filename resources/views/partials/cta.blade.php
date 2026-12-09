{{-- Contact / CTA: info lokasi & pemesanan di kiri, peta Google Maps di kanan --}}
@php
    $waNumber = $storeSettings['wa_number'] ?? config('dcemilinyuk.wa_number', '6281234567890');
    $waDigits = preg_replace('/[^0-9]/', '', $waNumber);
@endphp

<section class="section contact-section" id="contact">
    <div class="container">
        <div class="contact-card" data-cta-banner>
            <div class="contact-info">
                <h2 class="heading-lg">
                    Mampir atau <em>Pesan Online?</em>
                </h2>

                <p class="text-body contact-info__lead">
                    Mau cicipi langsung di tempat atau lebih praktis pesan dari rumah? Dua-duanya bisa.
                    Cek lokasi kami di peta, lalu pilih cara yang paling nyaman untukmu.
                </p>

                <ul class="contact-details">
                    <li>
                        <span class="contact-details__icon"><i class="fa-solid fa-location-dot"></i></span>
                        <div class="contact-details__text">
                            <span class="contact-details__label">Alamat</span>
                            <span class="contact-details__value">SMA Kemala Bhayangkari 1 Surabaya</span>
                        </div>
                    </li>
                    <li>
                        <span class="contact-details__icon"><i class="fa-regular fa-clock"></i></span>
                        <div class="contact-details__text">
                            <span class="contact-details__label">Jam Buka</span>
                            <span class="contact-details__value">Setiap hari, 08.00 – 21.00 WIB</span>
                        </div>
                    </li>
                    <li>
                        <span class="contact-details__icon"><i class="fa-brands fa-whatsapp"></i></span>
                        <div class="contact-details__text">
                            <span class="contact-details__label">WhatsApp</span>
                            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener"
                               class="contact-details__value contact-details__value--link">
                                +{{ ltrim($waDigits, '0') }}
                            </a>
                        </div>
                    </li>
                </ul>

                <div class="contact-actions">
                    <a href="#products" data-scroll-to="products" class="btn-primary contact-actions__order">
                        <span>Lihat Menu &amp; Pesan</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="contact-actions__wa">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>Chat WhatsApp</span>
                    </a>
                </div>
            </div>

            <div class="contact-map">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3112.315155868629!2d112.73177317373658!3d-7.311040092696916!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb430814f32d%3A0x741a12d1d109b1df!2sSMA%20Kemala%20Bhayangkari%201%20Surabaya!5e1!3m2!1sid!2sid!4v1796802780074!5m2!1sid!2sid"
                    title="Lokasi DcemilinYuk — SMA Kemala Bhayangkari 1 Surabaya"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</section>
