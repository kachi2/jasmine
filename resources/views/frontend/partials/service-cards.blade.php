<div @class(['hm-services', 'hm-services--row' => $services->count() === 4])>
    @foreach ($services as $service)
        <a class="hm-service" href="{{ route('subpages', $service->slug) }}">
            <span class="hm-service__photo"><img src="{{ asset('images/'.$service->image) }}" alt="" loading="lazy"></span>
            <h3>{{ $service->name }}</h3>
            <p>{{ $service->title }}</p>
        </a>
    @endforeach
</div>
