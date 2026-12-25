@extends('layouts.modern')

@section('page')
    <section class="pg-hero pg-error">
        <div class="hm-wrap">
            <h1>We can’t find that page</h1>
            <p>The link may be old or mistyped.</p>
            <div class="hm-actions">
                <a class="hm-btn hm-btn--accent" href="{{ route('index') }}">Go to the home page</a>
                <a class="hm-btn hm-btn--outline" href="{{ route('pages', \App\Enums\MenuSlug::Contact->value) }}">Contact us</a>
            </div>
        </div>
    </section>
@endsection
