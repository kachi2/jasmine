@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $blog->title,
        'parent' => $breadcrums,
        'banner' => $breadcrums->image ?? null,
    ])

    <section class="hm-section">
        <div class="hm-wrap pg-body">
            <div>
                @if ($blog->image)
                    <img class="pg-photo" src="{{ asset('images/'.$blog->image) }}" alt="">
                @endif
                <article class="pg-text pg-text--lead">{!! \App\Support\PastedHtml::clean($blog->contents) !!}</article>
            </div>
            @include('frontend.partials.contact-card')
        </div>
    </section>

    @if ($recent->isNotEmpty())
        <section class="hm-section hm-section--tint">
            <div class="hm-wrap">
                <div class="hm-head"><h2>More from our blog</h2></div>
                @include('frontend.partials.post-cards', ['blogs' => $recent->take(3)])
            </div>
        </section>
    @endif
@endsection
