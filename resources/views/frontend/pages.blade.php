@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', ['title' => $breadcrums->name, 'banner' => $breadcrums->image])

    <section class="hm-section pg-services">
        <div class="hm-wrap">
            @include('frontend.partials.service-cards', ['services' => $pages])
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
