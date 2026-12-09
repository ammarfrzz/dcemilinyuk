{{-- Testimonials: kartu ulasan yang bergerak horizontal saat halaman di-scroll ke bawah --}}
@php
    $testimonials = [
        [
            'text' => 'Asli bolen pisangnya bikin gagal diet! Rencana mau nyemil satu doang pas push rank ML, eh tau-tau satu box ludes sendiri wkwk. Mantap parah renyahnya!',
            'author' => 'Dimas "Gepeng"',
            'role' => 'Spesialis Begadang & Push Rank',
            'stars' => 5,
            'avatar' => 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?w=150&auto=format&fit=crop&q=80',
            'tag' => 'Langganan Cemilan',
        ],
        [
            'text' => 'Es Teh Tariknya gila sih seger beneran, bukan yang manis nyelekit di tenggorokan gitu. Pas banget diminum pas lagi pusing mikirin revisi skripsi 😭🔥',
            'author' => 'Nadhira Putri',
            'role' => 'Si Paling Butuh yang Manis',
            'stars' => 5,
            'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=150&auto=format&fit=crop&q=80',
            'tag' => 'Pecinta Minuman Segar',
        ],
        [
            'text' => 'Harga bersahabat banget di kantong akhir bulan, tapi rasa bintang lima bro! Risol mayonya lumer pas digigit, temen-temen kosan sampe pada ikutan nitip.',
            'author' => 'Mas Bagas',
            'role' => 'Duta Anak Kosan',
            'stars' => 5,
            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
            'tag' => 'Spesialis Risol Mayo',
        ],
        [
            'text' => 'Awalnya cuma iseng beli basreng pedas daun jeruknya, eh ketagihan dong... gurih renyah dan bumbunya nampol, ga alot sama sekali. Auto langganan tetap!',
            'author' => 'Kak Bella',
            'role' => 'Penyuka Cemilan Pedas',
            'stars' => 5,
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
            'tag' => 'Pecinta Pedas Nampol',
        ],
        [
            'text' => 'Packaging-nya rapi banget, nyampe kantor masih fresh dan higienis. Sekali buka di pantry langsung ludes diserbu anak satu divisi. Besok wajib order lagi sih!',
            'author' => 'Fajar Kurniawan',
            'role' => 'Tim Ngemil Kantor',
            'stars' => 5,
            'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150&auto=format&fit=crop&q=80',
            'tag' => 'Order Snack Box',
        ],
    ];
@endphp

<section class="section testimonials-section" id="testimonials">
    <div class="testimonials-ambient-glow testimonials-ambient-glow--1"></div>
    <div class="testimonials-ambient-glow testimonials-ambient-glow--2"></div>

    <div class="container">
        <div class="section-header text-center">
            <div data-text-reveal>
                <div class="section-label">
                    <i class="fa-solid fa-heart me-1"></i> Ulasan Cemilers
                </div>
                <h2 class="heading-lg">
                    <span class="text-line">Apa Kata</span>
                    <span class="text-line"><em>Mereka?</em></span>
                </h2>
                <p class="text-body" style="max-width: 520px; margin: 0 auto;">
                    Scroll ke bawah untuk menjelajahi cerita jujur dan pengalaman seru dari
                    temen-temen yang udah nyobain enaknya cemilan DcemilinYuk.
                </p>
            </div>
        </div>
    </div>

    <div class="testimonials-hscroll" data-testimonials-container>
        <div class="testimonials-track" data-testimonials-track>
            @foreach ($testimonials as $t)
                <article class="testimonial-card testimonial-card--slide">
                    <div class="testimonial-quote-bg" aria-hidden="true">
                        <i class="fa-solid fa-quote-right"></i>
                    </div>

                    <div class="testimonial-card__header">
                        <div class="testimonial-stars-wrap">
                            <div class="testimonial-stars">
                                @for ($s = 0; $s < $t['stars']; $s++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                            <span class="testimonial-rating-score">{{ number_format($t['stars'], 1) }}</span>
                        </div>
                        <span class="testimonial-tag">{{ $t['tag'] }}</span>
                    </div>

                    <div class="testimonial-body">
                        <div class="testimonial-text">"{{ $t['text'] }}"</div>
                    </div>

                    <div class="testimonial-author">
                        <div class="testimonial-avatar">
                            <img src="{{ $t['avatar'] }}" alt="{{ $t['author'] }}"
                                 class="testimonial-avatar-img" loading="lazy">
                        </div>
                        <div class="testimonial-info">
                            <div class="testimonial-name">{{ $t['author'] }}</div>
                            <div class="testimonial-role">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="testimonials-progress" aria-hidden="true">
            <span class="testimonials-progress__bar" data-testimonials-progress></span>
        </div>
    </div>
</section>
