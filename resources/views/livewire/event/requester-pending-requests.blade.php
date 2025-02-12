<div>
    <title>{{env('APP_NAME')}} - All My Pending Requests</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page"> All My Pending Requests</li>
            </ol>
        </nav>
        <div>
            @if (session()->has('message'))
                <div class="alert {{session('alert-class')}}">
                    {{ session('message') }}
                </div>
            @endif
        </div>
        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4" style="margin-left: 15px">All My Pending Requests</h1>
                <p class="mb-0" style="margin-left: 15px">View My Pending Requests  </p>
            </div>
            <div>
                <a href="{{ route('dashboard')}}" class="btn btn-danger d-inline-flex align-items-center" disabled>
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    &nbsp;Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="alert alert-warning alert-dismissible fade show col-11 rounded-1 shadow-lg pt-3" role="alert" style="margin:0 auto;">
            <strong>Please note: </strong>
            These are requests that are <span class="text-danger">pending approval.</span> Click on the <span class="text-info">View Approval Progress</span> to keep track of the approval process.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>

    <div class="card border-0 shadow" style="margin-left:15px; width:99%">
        <div class="card-body">
            <div class="table-responsive">
                <table id="roles" class="table table-centered table-nowrap mb-0 rounded table-hover">
                    <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">#</th>
                        <th class="border-0">Event Title</th>
                        <th class="border-0">Event Department</th>
                        <th class="border-0">Venue</th>
                        <th class="border-0">No. of Attendees</th>
                        <th class="border-0">Active</th>
                        <th class="border-0"><span class="text-success">Start Date</span></th>
                        <th class="border-0"><span class="text-danger">End Date</span></th>
                        <th class="border-0 rounded-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <!-- Item -->
                    @php $count = 0; @endphp
                    @foreach($events as $event)
                        <tr>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{++$count}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{$event->title}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{ $event->department_abbr }}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{$event->venue_name}}</span></div>
                                </a>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{$event->no_of_attendees}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div>
                                        @if($event->active)
                                            <span class="h6 fw-bolder text-success">Active</span>
                                        @else
                                            <span class="h6 fw-bolder text-danger">Deleted</span>
                                        @endif
                                    </div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center text-success">
                                    <div><span class="h6">{{date('jS M Y H:i A',strtotime($event->start))}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center text-danger">
                                    <div><span class="h6">{{date('jS M Y H:i A',strtotime($event->end))}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <div class="btn-group">
                                    <button class="btn btn-link text-dark dropdown-toggle dropdown-toggle-split m-0 p-0"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                            </path>
                                        </svg>
                                        <span class="visually-hidden">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu dashboard-dropdown dropdown-menu-start mt-2 py-1 border-gray-200">
                                        <a href="{{ route('manage-event', ['ulid' => $event->ulid]) }}" class="dropdown-item d-flex align-items-center text-info">
                                            <i class="fa fa-pen" aria-hidden="true"></i>
                                            &nbsp;Edit
                                        </a>
                                        <a href="{{ route('event-approval', ['ulid' => $event->ulid]) }}" class="dropdown-item d-flex align-items-center text-info">
                                            <i class="fa fa-eye" aria-hidden="true"></i>
                                            &nbsp;View Approval Progress
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $("#roles").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#roles_wrapper .col-md-6:eq(0)');
</script>
