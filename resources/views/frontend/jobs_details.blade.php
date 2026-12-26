@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $job->title,
        'parent' => $breadcrums,
        'banner' => $breadcrums->image ?? null,
    ])

    <section class="hm-section">
        <div class="hm-wrap">
            @include('frontend.partials.alert')
            <div class="pg-body">
                <div>
                    <article class="pg-text">{!! \App\Support\PastedHtml::clean($job->job_details) !!}</article>

                    @unless ($job->isExpired())
                        <form id="apply" class="fm pg-apply" action="{{ route('apply.job', $job->slug) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <fieldset>
                                <legend>Apply for this job</legend>
                                @include('frontend.partials.applicant-fields')
                            </fieldset>
                            @include('frontend.partials.captcha')
                            <button type="submit" class="hm-btn hm-btn--accent">Send application</button>
                        </form>
                    @endunless
                </div>

                <aside class="pg-contact">
                    <h2>At a glance</h2>
                    @include('frontend.partials.job-facts')
                    @if ($job->isExpired())
                        @include('frontend.partials.job-closed')
                    @else
                        <a class="hm-btn hm-btn--deep" href="#apply">Apply for this job</a>
                    @endif

                    @if ($jobs->isNotEmpty())
                        <h3>Other open roles</h3>
                        <ul class="pg-links">
                            @foreach ($jobs as $other)
                                <li><a href="{{ route('job-details', $other->slug) }}">{{ $other->title }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection
