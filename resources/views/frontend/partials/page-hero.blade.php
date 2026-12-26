<section class="pg-banner">
    <img @class(['pg-banner__photo', 'pg-banner__photo--faces' => $faces ?? false]) src="{{ \App\Support\PageBanner::url($banner ?? null) }}" alt="">
    <div class="hm-wrap pg-banner__inner">
        <h1>{{ $title }}</h1>
        <nav class="pg-crumbs" aria-label="Breadcrumb">
            <a href="{{ route('index') }}">Home</a>
            @if (($parent ?? null) && $parent->name !== 'Home')
                <a href="{{ route('pages', $parent->slug) }}">{{ $parent->name }}</a>
            @endif
            <span aria-current="page">{{ $title }}</span>
        </nav>
    </div>
</section>
