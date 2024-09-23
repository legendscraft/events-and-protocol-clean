<div>
    <title>{{env('APP_NAME')}} - Venue Charge</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Venue Charge</li>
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
                <h1 class="h4" style="margin-left: 15px">Venue Charge</h1>
                <p class="mb-0" style="margin-left: 15px">Create, Edit or Delete a Venue Charge</p>
            </div>
            @if (Gate::allows('permission','add-venue-charge'))
            <div>
                <a href="{{route('create-venueCharge')}}" class="btn btn-danger d-inline-flex align-items-center">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    &nbsp;Create a Venue Charge
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow" style="margin-left:15px;">
        <div class="card-body">
            <div class="table-responsive">
                <table id="venues1" class="table table-centered table-nowrap mb-0 rounded table-hover">
                    <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">#</th>
                        <th class="border-0">Venue Name</th>
                        <th class="border-0">Event Type</th>
                        <th class="border-0">Event Owner</th>
                        <th class="border-0">Charges</th>
                        <th class="border-0">Charge Per Capacity</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Date Created/Updated</th>
                        {{-- <th class="border-0">Created/Updated By</th> --}}
                        {{-- <th class="border-0">Active/Inactive</th> --}}
                        <th class="border-0 rounded-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <!-- Item -->
                    @php $count = 0; @endphp
                    @foreach($venueCharges as $venueCharge)
                        <tr>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{++$count}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{$venueCharge->venue_name}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{$venueCharge->event_type_name}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{$venueCharge->event_owner_types_name}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{$venueCharge->charges}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{$venueCharge->charge_per_capacity}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <div class="d-flex align-items-center">
                                    @if($venueCharge->active == 1)
                                    <span class="h6 text-success">Active</span>
                                @else
                                    <span class="h6 text-danger">Inactive</span>
                                @endif
                                </div>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{date('jS M Y H:i',strtotime($venueCharge->created_at))}}</span></div>
                                </a>
                            </td>
                            {{-- <td class="border-0">
                                <div class="d-flex align-items-center">
                                    @if($venue->delete_status == 0)
                                        <span class="h6 text-success">Active</span>
                                    @else
                                        <span class="h6 text-danger">Inactive</span>
                                    @endif
                                </div>
                            </td> --}}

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
                                        @if (Gate::allows('permission','edit-venue-charge'))
                                        <a class="dropdown-item d-flex align-items-center text-info" href="{{ route('edit-venueCharge', $venueCharge->id) }}">
                                            <i class="fa fa-pen" aria-hidden="true"></i>
                                            &nbsp;Edit
                                        </a>
                                        @endif
                                        {{-- @if (Gate::allows('permission','edit-venue-type'))
                                        <a class="dropdown-item d-flex align-items-center text-info" wire:click="deleteVenueArea({{ $venueArea->id }})">
                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                            &nbsp;Delete
                                        </a>
                                        @endif --}}
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <!-- End of Item -->
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $("#venues1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#venues1_wrapper .col-md-6:eq(0)');
</script>


