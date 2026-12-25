<ul class="pg-facts">
    @if ($job->location)
        <li><i class="fa fa-map-marker" aria-hidden="true"></i>{{ $job->location }}</li>
    @endif
    @if ($job->job_type)
        <li><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $job->job_type }}</li>
    @endif
    @if (trim((string) $job->salary_range, "0 \t") !== '')
        <li><i class="fa fa-money" aria-hidden="true"></i>{{ $job->salary_range }}</li>
    @endif
    @if ($job->industry)
        <li><i class="fa fa-tag" aria-hidden="true"></i>Job ID: {{ \Illuminate\Support\Str::after($job->industry->name, 'Job ID: ') }}</li>
    @endif
</ul>
