@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => 'Frequently asked questions',
        'lead' => 'How we screen, place and support our governesses and caregivers.',
    ])

    <section class="hm-section">
        <div class="hm-wrap pg-body">
            <div class="pg-faq">
                @forelse ($faqs as $faq)
                    <details @if ($loop->first) open @endif>
                        <summary>{{ $faq->title }}</summary>
                        <div class="pg-text">{!! \App\Support\PastedHtml::clean($faq->content) !!}</div>
                    </details>
                @empty
                    <p>There are no questions yet.</p>
                @endforelse
            </div>

            @include('frontend.partials.contact-card')
        </div>
    </section>
@endsection
