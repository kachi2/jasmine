@extends('layouts.app')

@section('body-class', 'modern')

@push('styles')
    @include('frontend.partials.styles')
    <link href="{{ asset('/assets/css/page.css') }}" rel="stylesheet"/>
    <link href="{{ asset('/assets/css/form.css') }}" rel="stylesheet"/>
@endpush

@section('contents')
<main class="hm">
    @yield('page')
</main>
@endsection
