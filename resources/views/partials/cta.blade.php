{{-- Contact / CTA: info lokasi & pemesanan di kiri, peta Google Maps di kanan --}}
@php
    $waNumber = $storeSettings['wa_number'] ?? config('dcemilinyuk.wa_number', '6282184445857');
    $waDigits = preg_replace('/[^0-9]/', '', $waNumber);
    $waDisplay = '+62 821-8444-5857';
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
                            <span class="contact-details__value">Jl. Bogangin Baru Blok D no 5</span>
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
                                {{ $waDisplay }}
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
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3112.2185427767918!2d112.70302907373687!3d-7.324889892683263!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fc998519c637%3A0x66164211ef66c802!2sJl.%20Bogangin%20Baru%20Blk.%20D%20No.5%2C%20Kedurus%2C%20Kec.%20Karangpilang%2C%20Surabaya%2C%20Jawa%20Timur%2060222!5e1!3m2!1sid!2sid!4v1796990299994!5m2!1sid!2sid"
                    width="600"
                    height="450"
                    style="border:0;"
                    title="Lokasi DcemilinYuk — Jl. Bogangin Baru Blok D No.5, Surabaya"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</section>

