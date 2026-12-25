<aside class="pg-contact">
    <h2>Talk to us</h2>
    <ul>
        <li><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:{{ str_replace(' ', '', (string) $settings->site_phone) }}">{{ $settings->site_phone }}</a></li>
        <li><i class="fa fa-envelope-o" aria-hidden="true"></i><a href="mailto:{{ $settings->site_email }}">{{ $settings->site_email }}</a></li>
        <li><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $settings->opening_hours }}</li>
        <li><i class="fa fa-map-marker" aria-hidden="true"></i>{{ $settings->address }}</li>
    </ul>
    @if ($requestButton ?? true)
        <a class="hm-btn hm-btn--deep" href="{{ route('pages', \App\Enums\MenuSlug::Quote->value) }}">Request a service</a>
    @endif
</aside>
