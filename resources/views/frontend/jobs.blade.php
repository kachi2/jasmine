@extends('layouts.modern')

@section('page')
    @include('frontend.partials.page-hero', [
        'title' => $breadcrums->name ?? 'Jobs',
        'lead' => 'See our open roles, or send us your CV to join the team.',
    ])

    <section class="hm-section">
        <div class="hm-wrap">
            <div class="hm-head"><h2>Open roles</h2></div>
            <div class="pg-jobs">
                @forelse ($jobs as $job)
                    <article @class(['pg-job', 'pg-job--closed' => $job->isExpired()])>
                        <div>
                            <h3><a href="{{ route('job-details', $job->slug) }}">{{ $job->title }}</a></h3>
                            @if ($job->company)
                                <p>{{ $job->company }}</p>
                            @endif
                            @include('frontend.partials.job-facts')
                        </div>
                        @if ($job->isExpired())
                            @include('frontend.partials.job-closed')
                        @else
                            <span class="hm-btn hm-btn--deep" aria-hidden="true">View and apply</span>
                        @endif
                    </article>
                @empty
                    <p>There are no open roles right now. You can still send us your CV below.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($team)
        <section class="hm-section hm-section--tint">
            <div class="hm-wrap pg-body">
                <div>
                    <h2 class="pg-title">{{ $team->title }}</h2>
                    <article class="pg-text">{!! \App\Support\PastedHtml::clean($team->job_details) !!}</article>
                </div>
                <aside class="pg-contact pg-contact--white">
                    <h2>Send us your CV</h2>
                    <p>For governesses, caregivers and personal assistants.</p>
                    <a class="hm-btn hm-btn--accent" href="{{ route('joinJasmine', $team->slug) }}">Join our team</a>
                </aside>
            </div>
        </section>
    @endif
@endsection
