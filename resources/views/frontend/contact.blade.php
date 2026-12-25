@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $breadcrums->name,
        'lead' => 'Send us a message, or call us during opening hours.',
    ])

    <section class="hm-section">
        <div class="hm-wrap pg-body">
            <form class="fm" action="{{ route('contact-email') }}" method="post">
                @csrf
                <input type="hidden" name="key" value="{{ $key }}">
                @include('frontend.partials.alert')
                <fieldset>
                    <legend>Send us a message</legend>
                    <div class="fm-grid">
                        <label>Name
                            <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                        </label>
                        <label>Phone
                            <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                        </label>
                        <label class="fm-wide">Email
                            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                        </label>
                        <label class="fm-wide">Message
                            <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
                        </label>
                    </div>
                </fieldset>
                @include('frontend.partials.captcha')
                <button type="submit" class="hm-btn hm-btn--accent">Send message</button>
            </form>

            @include('frontend.partials.contact-card')
        </div>
    </section>

    <div id="map_content" class="pg-map" data-lat="6.5095" data-lng="3.3711" data-zoom="12"></div>
@endsection
