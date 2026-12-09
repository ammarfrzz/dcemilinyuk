@extends('layouts.app')

@section('content')
    @include('partials.subpage-bar')

    @include('partials.products', ['fullCatalog' => true])

    @include('partials.footer')
@endsection
