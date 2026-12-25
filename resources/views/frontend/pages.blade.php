@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', ['title' => $breadcrums->name])

    <section class="hm-section">
        <div class="hm-wrap">
            @include('frontend.partials.service-cards', ['services' => $pages])
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
