@extends('layouts.app')

@section('content')
    @include('partials.subpage-bar', ['variant' => 'warm'])

    @include('partials.gallery')

    @include('partials.footer')
@endsection
