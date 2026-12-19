@extends('layouts.app')

@section('content')
    @include('partials.subpage-bar', ['variant' => 'warm'])

    @include('partials.about')

    @include('partials.footer')
@endsection
