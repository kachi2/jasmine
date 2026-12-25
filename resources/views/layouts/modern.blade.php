@extends('layouts.app')

@section('body-class', 'modern')

@push('styles')
    @include('frontend.partials.styles')
    <link href="{{ \App\Support\VersionedAsset::url('assets/css/page.css') }}" rel="stylesheet"/>
    <link href="{{ \App\Support\VersionedAsset::url('assets/css/form.css') }}" rel="stylesheet"/>
@endpush

@section('contents')
<main class="hm">
    @yield('page')
</main>
@endsection
