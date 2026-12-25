@extends('layouts.modern')

@section('page')
    <section class="pg-hero pg-error">
        <div class="hm-wrap">
            <h1>Too many requests</h1>
            <p>You have opened too many pages in a short time. Please wait {{ $exception->getHeaders()['Retry-After'] ?? 60 }} seconds and try again.</p>
        </div>
    </section>
@endsection
