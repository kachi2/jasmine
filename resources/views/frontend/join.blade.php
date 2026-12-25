@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $job->title,
        'lead' => 'Tell us which role suits you and send us your CV.',
        'parent' => $breadcrums,
    ])

    <section class="hm-section">
        <div class="hm-wrap pg-body">
            <form class="fm" action="{{ route('join.team', $job->slug) }}" method="post" enctype="multipart/form-data">
                @csrf
                @include('frontend.partials.alert')
                <fieldset>
                    <legend>Which role are you applying for?</legend>
                    <div class="fm-options">
                        @foreach (['Governess Services' => 'Governess', 'Care Givers' => 'Caregiver', 'Executive - Personal Assistant' => 'Executive / Personal Assistant'] as $value => $label)
                            <label class="fm-option">
                                <input type="radio" name="job_type" value="{{ $value }}" @checked(old('job_type') === $value) required>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <fieldset>
                    <legend>Your details</legend>
                    @include('frontend.partials.applicant-fields')
                </fieldset>
                @include('frontend.partials.captcha')
                <button type="submit" class="hm-btn hm-btn--accent">Send application</button>
            </form>

            @include('frontend.partials.contact-card', ['requestButton' => false])
        </div>
    </section>
@endsection
