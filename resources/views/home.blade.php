 @extends('layouts.app')

@section('content')
    {{-- Halaman Awal / Hero --}}
    @include('partials.hero')

    {{-- 1. Cara pesan --}}
    @include('partials.how-to-order')

    {{-- 4. Kategori favorit + best seller per kategori --}}
    @include('partials.categories')

    {{-- 5. Semua produk kami --}}
    @include('partials.products')

    {{-- 8. Testimoni --}}
    @include('partials.testimonials')

    {{-- 9. Siap order sekarang --}}
    @include('partials.cta')

    {{-- 10. Footer --}}
    @include('partials.footer')
@endsection
