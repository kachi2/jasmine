@php($lines = $settings->aboutLines())
<section class="hm-hero">
    <div class="hm-hero__text">
        <h1>{{ $lines[0] ?? $settings->site_name }}</h1>
        @isset($lines[1])
            <p>{{ $lines[1] }}</p>
        @endisset
        <div class="hm-actions">
            <a class="hm-btn hm-btn--accent" href="{{ route('pages', \App\Enums\MenuSlug::Quote->value) }}">Request a service</a>
            <a class="hm-btn hm-btn--outline" href="tel:{{ str_replace(' ', '', (string) $settings->site_phone) }}"><i class="fa fa-phone" aria-hidden="true"></i> {{ $settings->site_phone }}</a>
        </div>
    </div>

    @if ($sliders->isNotEmpty())
        <div class="hm-hero__slides">
            @foreach ($sliders as $slider)
                <div class="hm-slide">
                    <img src="{{ asset('images/'.$slider->image) }}" alt="{{ strip_tags((string) $slider->title) }}">
                    <a class="hm-slide__link" href="{{ url($slider->links ?? '/') }}">
                        <span>{!! $slider->title !!}</span>
                        @if ($slider->content)
                            <small>{!! $slider->content !!}</small>
                        @endif
                        <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</section>
