<div @class(['hm-posts', 'hm-posts--lead' => $lead ?? false])>
    @foreach ($blogs as $blog)
        <a class="hm-post" href="{{ route('blog.details', $blog->slug) }}">
            <span class="hm-post__photo"><img src="{{ asset('images/'.$blog->image) }}" alt="" loading="lazy"></span>
            <h3>{{ $blog->title }}</h3>
            <p>{{ \Illuminate\Support\Str::words(trim(html_entity_decode(strip_tags((string) $blog->contents))), 20) }}</p>
        </a>
    @endforeach
</div>
