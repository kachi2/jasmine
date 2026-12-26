@extends('layouts.modern')

@section('page')
@php($parent = $breadcrums instanceof \App\Models\SubMenu ? $breadcrums->menu : null)
    @include('frontend.partials.page-hero', [
        'title' => $breadcrums->name,
        'parent' => $parent,
        'faces' => true,
        'banner' => $breadcrums->image ?? null,
    ])

    <section class="hm-section">
        <div class="hm-wrap pg-body">
            <div>
                @if ($pages->metas)
                    <img class="pg-photo" src="{{ asset('images/'.$pages->metas) }}" alt="">
                @endif
                @if ($breadcrums->title)
                    <h2 class="pg-subtitle">{{ $breadcrums->title }}</h2>
                @endif
                <article class="pg-text pg-text--lead">{!! \App\Support\PastedHtml::clean($pages->contents) !!}</article>
            </div>

            @include('frontend.partials.contact-card')
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="hm-section hm-section--tint">
            <div class="hm-wrap">
                <div class="hm-head">
                    <h2>{{ $parent?->id === \App\Models\Menu::SERVICES_ID ? 'Other services' : 'Our services' }}</h2>
                    <a class="hm-more" href="{{ route('pages', 'services') }}">All services <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                </div>
                @include('frontend.partials.service-cards')
            </div>
        </section>
    @endif

    @include('frontend.partials.cta')
@endsection
