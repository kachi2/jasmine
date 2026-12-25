@extends('layouts.app')

@section('body-class', 'modern')

@push('styles')
    @include('frontend.partials.styles')
    <link href="{{ \App\Support\VersionedAsset::url('assets/css/home.css') }}" rel="stylesheet"/>
@endpush

@push('scripts')
    <script src="{{ \App\Support\VersionedAsset::url('assets/js/home.js') }}"></script>
@endpush

@section('contents')
<main class="hm">
    @include('frontend.minimal.slider')

    @if ($services->isNotEmpty())
        <section class="hm-section">
            <div class="hm-wrap">
                <div class="hm-head">
                    <h2>Our services</h2>
                    <a class="hm-more" href="{{ route('pages', 'services') }}">All services <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                </div>
                @include('frontend.partials.service-cards')
            </div>
        </section>
    @endif

    @if ($divisions = $settings->divisions())
        <section class="hm-section hm-section--tint">
            <div class="hm-wrap hm-about">
                <div>
                    <h2>{{ $about?->title ?: 'About us' }}</h2>
                    @if ($about)
                        <a class="hm-btn hm-btn--green" href="{{ route('subpages', $about->slug) }}">About Great Jasmine</a>
                    @endif
                </div>
                <ul class="hm-divisions">
                    @foreach ($divisions as $division)
                        <li>
                            <h3>{{ $division['name'] }}</h3>
                            <p>{{ $division['description'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="hm-section hm-section--deep">
            <div class="hm-wrap">
                <div class="hm-head">
                    <h2>What families say</h2>
                    <div class="hm-arrows">
                        <button type="button" class="hm-arrow" data-quotes="prev" aria-label="Previous testimonials"><i class="fa fa-long-arrow-left" aria-hidden="true"></i></button>
                        <button type="button" class="hm-arrow" data-quotes="next" aria-label="Next testimonials"><i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="hm-quotes">
                    @foreach ($testimonials as $testimonial)
                        <figure class="hm-quote">
                            <blockquote>{!! $testimonial->content !!}</blockquote>
                            <button type="button" class="hm-quote__more" aria-expanded="false" hidden>Read more</button>
                            <figcaption>{{ $testimonial->name }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($blogs->isNotEmpty())
        <section class="hm-section">
            <div class="hm-wrap">
                <div class="hm-head">
                    <h2>From our blog</h2>
                    <a class="hm-more" href="{{ route('pages', \App\Enums\MenuSlug::Blog->value) }}">All posts <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                </div>
                @include('frontend.partials.post-cards')
            </div>
        </section>
    @endif

    @include('frontend.partials.cta')
</main>
@endsection
