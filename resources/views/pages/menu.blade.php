@extends('layouts.app')

@section('content')
    @include('partials.subpage-bar', ['backHref' => route('home').'#products'])

    @include('partials.products', ['fullCatalog' => true])

    @include('partials.footer')
@endsection
