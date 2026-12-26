@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $breadcrums->name,
        'banner' => $breadcrums->image ?? null,
    ])

    <section class="hm-section">
        <div class="hm-wrap">
            @if ($blogs->isNotEmpty())
                @include('frontend.partials.post-cards', ['lead' => true])
            @else
                <p>There are no posts yet.</p>
            @endif
        </div>
    </section>

    @include('frontend.partials.cta')
@endsection
