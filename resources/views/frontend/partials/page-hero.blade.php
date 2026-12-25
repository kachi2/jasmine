<section class="pg-hero">
    <div class="hm-wrap pg-hero__inner">
        <div>
            <nav class="pg-crumbs" aria-label="Breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                @if (($parent ?? null) && $parent->name !== 'Home')
                    <a href="{{ route('pages', $parent->slug) }}">{{ $parent->name }}</a>
                @endif
                <span aria-current="page">{{ $title }}</span>
            </nav>
            <h1>{{ $title }}</h1>
            @if ($lead ?? null)
                <p>{{ $lead }}</p>
            @endif
        </div>
        @if ($image ?? null)
            <img src="{{ asset('images/'.$image) }}" alt="">
        @endif
    </div>
</section>
