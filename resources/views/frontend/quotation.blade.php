@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $breadcrums->name,
        'lead' => 'Choose what you need and when, and we will get back to you.',
    ])

    <section class="hm-section">
        <div class="hm-wrap pg-body">
            <form class="fm" action="{{ route('request-service') }}" method="post">
                @csrf
                <input type="hidden" name="key" value="{{ $key }}">

                @include('frontend.partials.alert')

                <fieldset>
                    <legend>What do you need?</legend>
                    <p class="fm-hint">Select one or more services.</p>
                    <div class="fm-services">
                        @foreach ($services as $service)
                            <label class="fm-service">
                                <input type="checkbox" name="services[]" value="{{ $service->name }}" @checked(in_array($service->name, (array) old('services', []), true))>
                                <img src="{{ asset('images/'.$service->image) }}" alt="">
                                <span>{{ $service->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset>
                    <legend>When do you need it?</legend>
                    <div class="fm-grid">
                        <label>Start date
                            <input type="date" name="start_date" value="{{ old('start_date') }}" required>
                        </label>
                        <label><span>End date <small>(optional)</small></span>
                            <input type="date" name="end_date" value="{{ old('end_date') }}">
                        </label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Your details</legend>
                    <div class="fm-grid">
                        <label>Name
                            <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required>
                        </label>
                        <label>Phone
                            <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                        </label>
                        <label>Email
                            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                        </label>
                        <label><span>City <small>(optional)</small></span>
                            <input type="text" name="city" value="{{ old('city') }}" autocomplete="address-level2">
                        </label>
                        <label class="fm-wide"><span>Address <small>(optional)</small></span>
                            <input type="text" name="address" value="{{ old('address') }}" autocomplete="street-address">
                        </label>
                        <label class="fm-wide">Tell us more about what you need
                            <textarea name="message" rows="6" required>{{ old('message') }}</textarea>
                        </label>
                    </div>
                </fieldset>

                @include('frontend.partials.captcha')

                <button type="submit" class="hm-btn hm-btn--accent">Send request</button>
            </form>

            @include('frontend.partials.contact-card', ['requestButton' => false])
        </div>
    </section>
@endsection
