@extends('admin.layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="row">
            @forelse ($jobs as $job )
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0">
                                <a href="#" class="link-2">{{$job->title}}</a> 
                              @if($job->status == 1)  <span class="badge badge-success ml-2">Active</span>
                              @else 
                              <span class="badge badge-secondary ml-2">Inactive</span>
                              @endif
                              @if ($job->isExpired())
                              <span class="badge badge-danger ml-2">Expired</span>
                              @endif
                            </h5>
                            <div class="dropdown ml-auto">
                                <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{route('admin.JobsEdit', $job->id)}}" class="dropdown-item">Edit</a>
                                      <a href="{{route('admin.JobsApplied', $job->id)}}" class="dropdown-item">View Applicants</a>
                                    @if($job->status == 1) 
                                    <x-admin.action :action="route('admin.JobsDisable', $job->id)" confirm="Are you sure?" class="dropdown-item">Disabled</x-admin.action>

                                    @else
                                    <x-admin.action :action="route('admin.JobsActivate', $job->id)" confirm="Are you sure?" class="dropdown-item">Activate</x-admin.action>
                                    @endif
                                    @if ($job->isExpired())
                                    <x-admin.action :action="route('admin.JobsReopen', $job->id)" confirm="Accept applications for this job again?" class="dropdown-item">Reopen</x-admin.action>
                                    @elseif (! $job->isJoinTeam())
                                    <x-admin.action :action="route('admin.JobsExpire', $job->id)" confirm="Mark this job as expired? It stays on the website but nobody can apply." class="dropdown-item">Mark as Expired</x-admin.action>
                                    @endif
                                    @unless ($job->isJoinTeam() || $job->jobs_applied_count)
                                    <x-admin.action :action="route('admin.JobsDelete', $job->id)" method="DELETE" confirm="Delete this job? This cannot be undone." class="dropdown-item text-danger">Delete</x-admin.action>
                                    @endunless
                                </div>
                            </div>
                        </div>
                         <div class="text-muted small mt-1 mb-3">{{$job->industry->name}}</div>
                        <div class="text-muted small mt-1 mb-3"></div>
                        <div class="progress mb-2" style="height: 5px;">
                            <div class="progress-bar bg-primary"></div>
                        </div>
                        {{-- <p>{!! substr($blog->contents,0,200) !!}.</p> --}}
                        <div class="row">
                            <div class="col">
                                <div class="text-muted mb-1 small">Location</div>
                                <div>{{$job->location}}</div>
                            </div>
                            <div class="col">
                                <div class="text-muted mb-1 small">Post On</div>
                                <div>{{$job->created_at->format('d-m-y h:ia')}}</div>
                            </div>
                        </div>
                    </div>
                    <hr class="m-0">
                    <div class="card-body">
                        <div class="small mb-2"></div>
                        <div class="avatar-group">
                            <div>{{$job->salary_range}}</div>
                         
                        </div> &nbsp; &nbsp; 
                        <span class=""><i class="fa fa-eye"> </i> {{$job->views > 0? $job->views :'0'}}</span> 
                        <span style="float:right"> Applicants: {{$job->applicants > 0?$job->applicants:'0'  }}</span>
                    </div>
                </div>
            </div>
            @empty
            @endforelse
        </div>

      

    </div>

  
@endsection

@section('script')
<script>




$('.clockpicker-example').clockpicker({
    autoclose: true
});

$('input[name="date"]').daterangepicker({
  singleDatePicker: true,
  showDropdowns: true
});

let message = {!! json_encode(Session::get('message')) !!};
let msg = {!! json_encode(Session::get('alert')) !!};
//alert(msg);
toastr.options = {
        timeOut: 8000,
        progressBar: true,
        showMethod: "slideDown",
        hideMethod: "slideUp",
        showDuration: 200,
        hideDuration: 200
    };
if(message != null && msg == 'success'){
toastr.success(message);
}else if(message != null && msg == 'error'){
    toastr.error(message);
}
</script>
@endsection