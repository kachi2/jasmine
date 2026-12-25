<section class="hm-cta">
    <div class="hm-wrap hm-cta__inner">
        <div>
            <h2>Tell us what your home needs</h2>
            <p>{{ $settings->opening_hours }} · {{ $settings->address }}</p>
        </div>
        <div class="hm-actions">
            <a class="hm-btn hm-btn--deep" href="{{ route('pages', \App\Enums\MenuSlug::Quote->value) }}">Request a service</a>
            <a class="hm-btn hm-btn--line" href="{{ route('pages', \App\Enums\MenuSlug::Jobs->value) }}">Work with us</a>
        </div>
    </div>
</section>
