<main>
    <title>{{env('APP_NAME')}} - Dashboard</title>
    <link rel="stylesheet" href="/assets/plugins/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" href="/assets/plugins/customselect/css/jquery-customselect.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/toastr.min.css">
    <!-- DataTables -->
    <link type="text/css" href="/assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link type="text/css" href="/assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css" rel="stylesheet">
    <link type="text/css" href="/assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css" rel="stylesheet">

    <div class="font-sans container">
        <div class="row mb-4">
            <div class="card">
                <div class="card-header">
                    <p class="h5 text-gray-600">
                        Hi <span class="text-info">{{auth()->user()->username}}</span>,
                        what would you like to do?
                    </p>
                    <div class="row mt-1">
                        <div role="separator" class="dropdown-divider my-2 border border-1 border-gray-300"></div>
                    </div>
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item border border-1 border-gray-300 rounded shadow-md m-1">
                            <a wire:click="setActiveTab('tab_1')"
                               class="nav-link px-3 py-2 bg-gray-200 rounded-md transition duration-200 {{ session()->get('tabValue') === 'tab_1' ? 'bg-gray-700 text-white' : 'hover:bg-gray-200' }}"
                               href="#">
                                <i class="fa fa-search" aria-hidden="true"></i>
                                Book a Venue
                            </a>
                        </li>
                        <li class="nav-item border border-1 border-gray-300 rounded shadow-md m-1">
                            <a wire:click="setActiveTab('tab_2')"
                               class="nav-link px-3 py-2 bg-gray-200 rounded-md transition duration-200 {{ session()->get('tabValue') === 'tab_2' ? 'bg-gray-700 text-white' : 'hover:bg-gray-200' }}"
                               href="#">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                View Events Calendar
                            </a>
                        </li>
                        <li class="nav-item border border-1 border-gray-300 rounded shadow-md m-1">
                            <a wire:click="setActiveTab('tab_3')"
                               class="nav-link px-3 py-2 bg-gray-200 rounded-md transition duration-200 {{ session()->get('tabValue') === 'tab_3' ? 'bg-gray-700 text-white' : 'hover:bg-gray-200' }}"
                               href="#">
                                <i class="fa fa-hourglass" aria-hidden="true"></i>
                                View my Action List
                            </a>
                        </li>
                        <li class="nav-item border border-1 border-gray-300 rounded shadow-md m-1">
                            <a wire:click="setActiveTab('tab_4')"
                               class="nav-link px-3 py-2 bg-gray-200 rounded-md transition duration-200 {{ session()->get('tabValue') === 'tab_4' ? 'bg-gray-700 text-white' : 'hover:bg-gray-200' }}"
                               href="#">
                                <i class='fas fa-comments' aria-hidden="true"></i>
                                Engage Booking Assistant
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    @if (session()->get('tabValue') === 'tab_1')
                        <div class="col-12 col-sm-12 col-xl-12 mb-4 ">
                            <div class="card shadow border border-1 border-gray-300">
                                <div class="card-header">
                                    <p class="h6 text-gray-700">Check Venue Availability:</p>
                                    <span class="small text-secondary">For SBS venues, a specific venue must be assigned to you by the respective venue administrator through this system.</span>
                                </div>
                                <div class="card-body">
                                    <div class="row d-block d-xl-flex align-items-center">
                                        <form wire:submit.prevent="submit" autocomplete="off">
                                            <div class="row mt-2">
                                                <div class="col-md-10 mb-3">
                                                    <div class="form-group mt-2" wire:ignore>
                                                        <label for="selected_venue">Select Venue *</label>
                                                        <select wire:model="selected_venue" class="form-control custom-select" id="selected_venue">
                                                            <option value="">Select Venue</option>
                                                            @foreach($venues as $venue)
                                                                <option value="{{ $venue->venue_id }}">
                                                                    <strong>{{ 'Venue: '.$venue->venue_name.' | Capacity: '.$venue->capacity.' | Location: '.$venue->venue_area_name.' | Campus: '.$venue->campus_name }}</strong>
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('selected_venue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-5 mb-3">
                                                    <span class="text-warning">Between </span>
                                                    <div class="form-group">
                                                        <label for="start_date_time">Start Date/Time *</label>
                                                        <div class="form-group">
                                                            <input wire:model="start_date_time" class="form-control border-success" id="start_date_time" type="text" placeholder="Select Start Date and Time">
                                                        </div>
                                                        @error('start_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-5 mb-3">
                                                    <span class="text-warning">And </span>
                                                    <div class="form-group">
                                                        <label for="end_date_time">End Date/Time *</label>
                                                        <div class="form-group">
                                                            <input wire:model="end_date_time" class="form-control border-secondary" id="end_date_time" type="text" placeholder="Select End Date and Time">
                                                        </div>
                                                        @error('end_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            @if(!empty($date_validation))
                                                <div class="row mt-2">
                                                    <div class="col-md-10">
                                                        <div class="alert alert-danger alert-dismissible fade show align-items-center justify-content-center border border-warning border-1" role="alert">
                                                            <span>
                                                                <strong>Oops! </strong>{{$date_validation}}
                                                            </span>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="mt-3">
                                                <button type="submit" class="btn btn-info">Check Availability</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @if (session()->has('venueEvents'))
                                <div class="card border-0 shadow border border-1 border-gray-300 mt-2 alert alert-gray-300">
                                    <div class="card-body">
                                        <div class="row d-block d-xl-flex align-items-center">
                                            @if(session()->get('venueEvents')->count() > 0)
                                                <div class="row">
                                                    <div class="col-md-9 mb-3">
                                                        <h2 class="text-lg font-semibold mt-2">
                                                            Displaying scheduled events in <span class="text-info">{{session()->get('selectedVenue')}}</span> from <span class="text-info">{{session()->get('selectedStartDateTime')}}</span> to <span class="text-info">{{session()->get('selectedEndDateTime')}}</span>
                                                        </h2>
                                                        <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                                    </div>
                                                    <div class="col-md-2 mb-3">
                                                        <button class="btn btn-danger shadow-lg text-white font-weight-bolder" wire:click="clearVenueAvailabilitySearch('')">
                                                            <i class="fa fa-eraser" aria-hidden="true"></i>
                                                            Clear Search
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="w-full mx-auto">
                                                    <p>
                                                        Click to <strong>expand/collapse</strong>
                                                        <a class="btn btn-xs btn-warning shadow" href="{{route('dashboard')}}">
                                                            Book this venue
                                                        </a>
                                                    </p>
                                                    <div class="shadow bg-gray-50">
                                                        @foreach(session()->get('venueEvents') as $venueEvent)
                                                            <div class="tab w-full overflow-hidden border-t">
                                                                <input class="absolute opacity-0 " id="tab-multi-{{$venueEvent->event_id}}" type="checkbox" name="tabs">
                                                                <label class="block p-5 leading-normal cursor-pointer" for="tab-multi-{{$venueEvent->event_id}}">
                                                                    <span class="text-success"><strong>{{'Event : '.$venueEvent->title}}</strong></span>
                                                                </label>
                                                                <div class="tab-content overflow-hidden border-l-2 bg-gray-100 border-indigo-500 leading-normal">
                                                                    <ul class="p-5">
                                                                        <li>
                                                                            <span class="small">Purpose:</span>
                                                                            <span class="small text-success">{{$venueEvent->purpose}}</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="small">Starts:</span>
                                                                            <span class="small text-success">{{date('jS M Y H:i A',strtotime($venueEvent->start))}}</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="small">Ends:</span>
                                                                            <span class="small text-danger">{{date('jS M Y H:i A',strtotime($venueEvent->end))}}</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="small">Event Department:</span>
                                                                            <span class="small text-info">{{$venueEvent->dept_name}}</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="small">Created On:</span>
                                                                            <span class="small text-purple">{{date('jS M Y H:i A',strtotime($venueEvent->created_at))}}</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="small">Created By:</span>
                                                                            <span class="small text-warning"><strong>{{$venueEvent->username.' ('.$venueEvent->email.')'}}</strong></span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="small">Available on Calendar?</span>
                                                                            @if($venueEvent->approved)
                                                                                <span class="small text-success"><strong>YES</strong></span>
                                                                            @else
                                                                                <span class="small text-danger"><strong>NO</strong> (awaiting approval)</span>
                                                                            @endif
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <div class="row">
                                                    <div class="col-md-9 mb-3">
                                                        <h2 class="text-lg font-semibold mt-2">
                                                            Displaying scheduled events in <span class="text-info">{{session()->get('selectedVenue')}}</span> from <span class="text-info">{{session()->get('selectedStartDateTime')}}</span> to <span class="text-info">{{session()->get('selectedEndDateTime')}}</span>
                                                        </h2>
                                                        <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                                    </div>
                                                    <div class="col-md-2 mb-3">
                                                        <button class="btn btn-danger shadow-lg text-white font-weight-bolder" wire:click="clearVenueAvailabilitySearch('')">
                                                            <i class="fa fa-eraser" aria-hidden="true"></i>
                                                            Clear Search
                                                        </button>
                                                    </div>
                                                </div>

                                                <h2 class="text-lg font-semibold mt-2 text-success">
                                                    Great news! <span class="text-secondary">{{session()->get('selectedVenue')}}</span> is available
                                                    <a class="btn btn-xs btn-warning shadow" href="{{route('dashboard')}}">
                                                        Book it now
                                                    </a>
                                                </h2>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @elseif (session()->get('tabValue') === 'tab_2')
                        <div class="col-12 col-sm-12 col-xl-12 mb-4 ">
                            <div class="card shadow border border-1 border-gray-300">
                                <div class="card-header">
                                    <p class="h6 text-gray-700">Would you like to apply the filters below?</p>
                                </div>
                                <div class="card-body">
                                    <div class="row d-block d-xl-flex align-items-center">
                                        <form wire:submit.prevent="filterCalendar" autocomplete="off">

                                            <div class="row mt-2">
                                                <div class="col-md-10 mb-3">
                                                    <div class="form-group mt-2" wire:ignore>
                                                        <label for="filtered_venue">Select Venue Location</label>
                                                        <select wire:model="filtered_venue_area" class="form-control custom-select" id="filtered_venue_area">
                                                            <option value="">Select Venue Location</option>
                                                            @foreach($venue_areas as $venue_area)
                                                                <option value="{{ $venue_area->venue_area_id }}">
                                                                    <strong>{{ 'Venue Location: '.$venue_area->venue_area_name.' | Campus: '.$venue_area->campus_name }}</strong>
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('filtered_venue_area') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-10 mb-3">
                                                    <div class="form-group mt-2" wire:ignore>
                                                        <label for="filtered_venue">Select Venue</label>
                                                        <select wire:model="filtered_venue" class="form-control custom-select" id="filtered_venue">
                                                            <option value="">Select Venue</option>
                                                            @foreach($venues as $venue)
                                                                <option value="{{ $venue->venue_id }}">
                                                                    <strong>{{ 'Venue: '.$venue->venue_name.' | Capacity: '.$venue->capacity.' | Location: '.$venue->venue_area_name.' | Campus: '.$venue->campus_name }}</strong>
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    @error('filtered_venue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="row mt-2">
                                                <div class="col-md-5 mb-3">
                                                    <span class="text-warning">From: </span>
                                                    <div class="form-group">
                                                        <label for="filtered_start_date_time">Start Date/Time</label>
                                                        <div class="form-group">
                                                            <input wire:model="filtered_start_date_time" class="form-control border-success" id="filtered_start_date_time" type="text" placeholder="Select Start Date and Time">
                                                        </div>
                                                        @error('filtered_start_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-5 mb-3">
                                                    <span class="text-warning">To or before: </span>
                                                    <div class="form-group">
                                                        <label for="filtered_end_date_time">End Date/Time</label>
                                                        <div class="form-group">
                                                            <input wire:model="filtered_end_date_time" class="form-control border-secondary" id="filtered_end_date_time" type="text" placeholder="Select End Date and Time">
                                                        </div>
                                                        @error('filtered_end_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            @if(!empty($filter_validation))
                                                <div class="row mt-2">
                                                    <div class="col-md-10">
                                                        <div class="alert alert-danger alert-dismissible fade show align-items-center justify-content-center border border-warning border-1" role="alert">
                                                            <span>
                                                                <strong>Oops! </strong>{{$filter_validation}}
                                                            </span>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="row mt-2">
                                                <div class="col-md-5 mb-3">
                                                    <button type="submit" class="btn btn-info">Filter Calendar</button>
                                                </div>
                                                <div class="col-md-5 mb-3">
                                                    <button class="btn btn-warning shadow-lg font-weight-bolder" wire:click="skipCalendarFilter('')">
                                                        Skip the Filters & Book a Venue
                                                        <i class='fas fa-angle-double-right'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            @if (session()->has('appliedCalendarFilters'))
                                <div class="card border-0 shadow border border-1 border-gray-300 mt-2 alert alert-gray-300">
                                    <div class="card-body">
                                        <div class="row d-block d-xl-flex align-items-center">
                                            <div class="row">
                                                <div class="col-md-7 mb-3">
                                                    <h2 class="text-lg font-semibold mt-2">
                                                        Preferred Calendar Filter:
                                                    </h2>
                                                    <div role="separator" class="dropdown-divider border-1 border-gray-200"></div>
                                                    <ul>
                                                        @if(session()->has('filteredVenueAreaName'))
                                                            <li>Venue Location: <span class="text-info">{{session()->get('filteredVenueAreaName')}}</span></li>
                                                        @endif
                                                        @if(session()->has('filteredVenueName'))
                                                            <li>Venue: <span class="text-info">{{session()->get('filteredVenueName')}}</span></li>
                                                        @endif
                                                        @foreach(session()->get('appliedCalendarFilters') as $key => $value)
                                                            @if($key === 'filtered_start_date_time')
                                                                <li>Start Date/Time: <span class="text-success">{{date('jS M Y H:i A',strtotime($value))}}</span></li>
                                                            @elseif($key === 'filtered_end_date_time')
                                                                <li>End Date/Time: <span class="text-secondary">{{date('jS M Y H:i A',strtotime($value))}}</span></li>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                <div class="col-md-2 mb-3">
                                                    <a href="{{route('dashboard')}}" class="btn btn-success shadow-lg font-weight-bolder text-white">
                                                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                        Apply Filter
                                                    </a>
                                                </div>
                                                <div class="col-md-2 mb-3">
                                                    <button class="btn btn-danger shadow-lg text-white font-weight-bolder" wire:click="clearCalendarFilterSearch('')">
                                                        <i class="fa fa-eraser" aria-hidden="true"></i>
                                                        Clear Filter
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>
                    @elseif (session()->get('tabValue') === 'tab_3')
                        <div class="col-12 col-sm-12 col-xl-12 mb-4 ">
                            <div class="card shadow border border-1 border-gray-300">
                                <div class="card-header">
                                    <div class="py-2 d-flex align-items-center justify-content-between flex-wrap">
                                    <p class="h6 text-gray-700">My Action List:</p>
                                    <div class="dropdown" style="margin-left: auto;">
                                        <button class="btn btn-info d-inline-flex align-items-center me-2" id="filterBtn" data-bs-toggle="collapse" data-bs-target="#filterContainer" aria-expanded="false" aria-controls="filterContainer">
                                            <i class="fa fa-filter me-1"></i>
                                            Filter Events
                                        </button>
                                    </div>
                                </div>
                                <div class="collapse m-3" id="filterContainer">
                                    <div class="card card-body">
                                        <form id="filterForm" wire:submit.prevent="filterEvents">
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label for="startDate" class="form-label">Start Date</label>
                                                    <input type="date" class="form-control" id="startDate" wire:model.defer="startDate">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label for="endDate" class="form-label">End Date</label>
                                                    <input type="date" class="form-control" id="endDate" wire:model.defer="endDate">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary" wire:click="filterEvents">Apply Filter</button>
                                            <button type="button" class="btn btn-secondary" wire:click="resetFilters">Reset Filters</button>
                                        </form>
                                    </div>
                                    @if($startDate || $endDate)
                                        <div class="mb-2">
                                            <strong>Active Filters:</strong>
                                            <ul>
                                                @if($startDate)<li>Start Date: <span class="text-info">{{$startDate}}</span></li>@endif
                                                @if($endDate)<li>End Date: <span class="text-info">{{$endDate}}</span></li>@endif
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                                <div class="card-body">

                                    <div class="row d-block d-xl-flex align-items-center">
                                        <div class="table-responsive">
                                            <table id="my_action_list" class="table table-centered table-nowrap mb-0 rounded table-hover">
                                                <thead class="thead-light">
                                                <tr>
                                                    <th class="border-0 rounded-start">#</th>
                                                    <th class="border-0">Event Name</th>
                                                    <th class="border-0">Start</th>
                                                    <th class="border-0">End</th>
                                                    <th class="border-0">Venue & Location</th>
                                                    <th class="border-0">Approved</th>
                                                    <th class="border-0">Created On</th>
                                                    <th class="border-0">Created By</th>
                                                    <th class="border-0 rounded-end">Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($all_my_action_list->count() > 0)
                                                    @php $count = 0; @endphp
                                                    @foreach($all_my_action_list as $my_action_list_item)
                                                        <tr {{--@if($my_action_list_item->active == 0) style="background-color: #FFE5E5;" @endif--}}>
                                                            <td class="border-0">
                                                                <a href="#" class="d-flex align-items-center">
                                                                    <span class="h6">{{++$count}}</span>
                                                                </a>
                                                            </td>
                                                            <td class="border-0">
                                                                <div style="max-width: 200px; white-space: normal; word-wrap: break-word;">
                                                                    <span class="h6 fw-bolder">{{$my_action_list_item->title}}</span>
                                                                </div>
                                                                <div class="small text-gray-700" style="max-width: 300px; white-space: normal; word-wrap: break-word;">
                                                                    Purpose: {{$my_action_list_item->purpose}}
                                                                </div>
                                                            </td>
                                                            <td class="border-0">
                                                                <div class="d-flex align-items-center">
                                                                        <span class="small text-success">
                                                                            <strong>{{date('jS M Y H:i A',strtotime($my_action_list_item->start))}}</strong>
                                                                        </span>
                                                                </div>
                                                            </td>
                                                            <td class="border-0">
                                                                <div class="d-flex align-items-center">
                                                                        <span class="small text-secondary">
                                                                            <strong>{{date('jS M Y H:i A',strtotime($my_action_list_item->end))}}</strong>
                                                                        </span>
                                                                </div>
                                                            </td>
                                                            <td class="border-0">
                                                                <a href="#" class="d-flex align-items-center">
                                                                    <span class="small fw-bolder"><strong>{{$my_action_list_item->venue_name}}</strong></span>
                                                                </a>
                                                                <span class="small text-gray-700">Location: {{$my_action_list_item->venue_area_name}}</span><br/>
                                                                <span class="small text-gray-500">Attendees/Capacity: {{$my_action_list_item->no_of_attendees.'/'.$my_action_list_item->capacity}}</span><br/>
                                                                {{-- @php $venueUtilization = ($my_action_list_item->no_of_attendees / $my_action_list_item->capacity) * 100 @endphp
                                                                <span class="small text-secondary">Venue Utilization: {{number_format($venueUtilization, 2).'%'}}</span> --}}
                                                            </td>
                                                            <td class="border-0">
                                                                @if($my_action_list_item->active == 0)
                                                                    @php $wasThisEventDeclined = \App\Http\Livewire\Home::checkIfEventWasDeclined($my_action_list_item->event_ulid); @endphp
                                                                    @if($my_action_list_item->approved == 1)
                                                                        <a href="#" class="d-flex align-items-center bg-danger text-white shadow-md rounded p-1">
                                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                                            <span class="m-1"><strong>Deleted Event</strong></span>
                                                                        </a>
                                                                    @else
                                                                        <a href="#" class="d-flex align-items-center @if($wasThisEventDeclined) bg-secondary @else bg-danger @endif text-white shadow-md rounded p-1">
                                                                            @if($wasThisEventDeclined)
                                                                                <i class="fa fa-thumbs-down" aria-hidden="true"></i>
                                                                                <span class="m-1"><strong>Declined</strong></span>
                                                                            @else
                                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                                                <span class="m-1"><strong>Deleted Request</strong></span>
                                                                            @endif
                                                                        </a>
                                                                    @endif
                                                                    <span class="small text-gray-500">
                                                                        This event is no longer active
                                                                    </span>
                                                                @else
                                                                    @if($my_action_list_item->approved == 1)
                                                                        <span class="d-flex align-items-center justify-content-center text-white bg-success w-20 border-0 rounded p-1" style="font-size: 1.2rem; font-weight: bold;">
                                                                            Yes
                                                                        </span>
                                                                        <span class="small text-info">
                                                                            Available on Calendar
                                                                        </span>
                                                                    @else
                                                                        <span class="d-flex align-items-center justify-content-center text-white bg-danger w-20 border-0 rounded p-1" style="font-size: 1.2rem; font-weight: bold;">
                                                                            <strong>No</strong>
                                                                        </span>
                                                                        <span class="small text-secondary">
                                                                            Not on Calendar
                                                                        </span>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td class="border-0">
                                                                <span class="small text-purple">{{date('jS M Y H:i A',strtotime($my_action_list_item->created_at))}}</span>
                                                            </td>
                                                            <td class="border-0">
                                                                <a href="#" class="d-flex align-items-center">
                                                                    <span class="h6 fw-bolder text-tertiary">{{$my_action_list_item->username}}</span>
                                                                </a>
                                                                <p>
                                                                    <span class="small text-gray-600">Email: {{$my_action_list_item->email}}</span> |
                                                                    <span class="small text-info">For: {{$my_action_list_item->dept_name}}</span>
                                                                </p>
                                                            </td>
                                                            <td class="border-1 border-gray-300 shadow-lg">
                                                                <a href="{{url('/event-approval').'/'.$my_action_list_item->event_ulid}}" class="btn btn-sm btn-warning shadow" target="_blank">
                                                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                                                    View
                                                                </a>
                                                                @if($my_action_list_item->active == 1)
                                                                    @if($my_action_list_item->approved == 0)
                                                                        @if($my_action_list_item->managed_locally == 1)
                                                                            @if($user->hasRole('Admin') || $user->hasRole('EventsAdmin'))
                                                                                <a href="{{url('/event-approval').'/'.$my_action_list_item->event_ulid}}" class="btn btn-sm btn-tertiary shadow">
                                                                                    <i class="fa fa-check-square" aria-hidden="true"></i>
                                                                                    Allocate a Venue
                                                                                </a>
                                                                            @else
                                                                                <p class="text-info">
                                                                                    <span class="small">Awaiting Venue Allocation.</span>
                                                                                </p>
                                                                            @endif
                                                                        @else

                                                                            @if($user->hasRole('Admin') || $user->hasRole('EventsAdmin'))
                                                                                <button class="btn btn-sm btn-success shadow m-1 action-event" data-id="{{$my_action_list_item->event_ulid}}" data-type="{{ 1 }}">
                                                                                    <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                                    @if($user->hasRole('Admin'))
                                                                                        Approve <span class="text-warning">(as Admin)</span>
                                                                                    @elseif($user->hasRole('EventsAdmin'))
                                                                                        Approve <span class="text-warning">(as Venue Approver)</span>
                                                                                    @endif
                                                                                </button>
                                                                                <button class="btn btn-sm btn-danger shadow m-1 action-event" data-id="{{$my_action_list_item->event_ulid}}" data-type="{{ 0 }}">
                                                                                    <i class="fa fa-thumbs-down" aria-hidden="true"></i>
                                                                                    @if($user->hasRole('Admin'))
                                                                                        Decline <span class="text-warning">(as Admin)</span>
                                                                                    @elseif($user->hasRole('EventsAdmin'))
                                                                                        Decline <span class="text-warning">(as Venue Approver)</span>
                                                                                    @endif
                                                                                </button>
                                                                            @else
                                                                                <p class="text-info">
                                                                                    <span class="small">Awaiting Approval.</span>
                                                                                </p>
                                                                            @endif

                                                                        @endif
                                                                    @else
                                                                        <p class="text-warning">
                                                                            <span class="small">No <strong>Approve</strong> or <strong>Decline</strong> Actions.</span>
                                                                        </p>
                                                                    @endif

                                                                    @php
                                                                        $startDate = \Illuminate\Support\Carbon::parse($my_action_list_item->start);
                                                                    @endphp
                                                                    @if ($startDate->gt(now()))
                                                                        <div>
                                                                            <button class="btn btn-sm btn-secondary shadow action-event" data-id="{{ $my_action_list_item->event_ulid}}" data-type="{{ 2 }}">
                                                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                                                @if($user->hasRole('Admin'))
                                                                                    Delete <span class="text-warning">(as Admin)</span>
                                                                                @elseif($user->hasRole('EventsAdmin'))
                                                                                    Delete <span class="text-warning">(as Venue Approver)</span>
                                                                                @else
                                                                                    Delete <span class="text-warning">(as Event Creator)</span>
                                                                                @endif
                                                                            </button>
                                                                        </div>
                                                                    @else
                                                                        <p class="text-danger">
                                                                            <span class="small">Can't delete past or current events.</span>
                                                                        </p>
                                                                    @endif
                                                                @else
                                                                    <p class="text-danger">
                                                                        <span class="small">This event is no longer active.</span>
                                                                    </p>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif (session()->get('tabValue') === 'tab_4')
                        <div class="col-12 col-sm-12 col-xl-12 mb-4 ">
                            <div class="card shadow border border-1 border-gray-300">
                                <div class="card-header">
                                    <p class="h6 text-gray-700">
                                        Venue Booking Assistant.
                                        <span class="small text-warning">In the Works <i class='fas fa-brain'></i></span>
                                    </p>
                                </div>
                                <div class="card-body">
                                    <div class="row d-block d-xl-flex align-items-center">
                                        <div class="bg-white p-4 shadow rounded-lg mx-auto">
                                            <h2 class="text-lg mb-2">Conversation:</h2>

                                            <div class="h-64 overflow-y-auto border border-gray-300 p-3 rounded bg-gray-50">
                                                @foreach($responses as $response)
                                                    @if(isset($response['user']))
                                                        <div class="user-message">
                                                            <strong>You:</strong> {{ $response['user'] }}
                                                        </div>
                                                    @endif
                                                    @if(isset($response['bot']))
                                                        <div class="bot-message">
                                                            <strong>Bot:</strong> {{ $response['bot'] }}
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>

                                            <div class="mt-3 flex" style="pointer-events: none;">
                                                <input type="text" class="flex-1 p-2 border rounded-lg" wire:model="message" wire:keydown.enter="sendMessage"
                                                       placeholder="Ask about venue availability..." disabled/>
                                                <button wire:click="sendMessage"
                                                        class="bg-info text-white px-4 py-2 rounded-r-md hover:bg-warning">Send</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="/assets/plugins/flatpickr/js/flatpickr.js"></script>
    <script src="/assets/plugins/full-calendar/js/jquery.min.js"></script>
    <script src="/assets/plugins/full-calendar/js/moment.min.js"></script>
    <script src="/assets/plugins/full-calendar/js/toastr.min.js"></script>
    <script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="/assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="/assets/plugins/datatables-responsive/js/dataTables.responsive.js"></script>
    <script src="/assets/plugins/datatables-responsive/js/responsive.bootstrap4.js"></script>
    <script src="/assets/plugins/datatables-buttons/js/dataTables.buttons.js"></script>
    <script src="/assets/plugins/datatables-buttons/js/buttons.bootstrap4.js"></script>
    <script src="/assets/plugins/jszip/jszip.min.js"></script>
    <script src="/assets/plugins/pdfmake/pdfmake.js"></script>
    <script src="/assets/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="/assets/plugins/datatables-buttons/js/buttons.html5.js"></script>
    <script src="/assets/plugins/datatables-buttons/js/buttons.print.js"></script>
    <script src="/assets/plugins/datatables-buttons/js/buttons.colVis.js"></script>
    <script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>

    <script>
        document.addEventListener('livewire:load', function () {
            // selected_venue -----------------------------------
            // Initialize custom select plugin
            $('#selected_venue').customselect();

            // Update Livewire when the value changes
            $('#selected_venue').on('change', function () {
                let selectedValue = $(this).val();
            @this.set('selected_venue', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#selected_venue').customselect();
            });

            // filtered_venue_area -----------------------------------
            // Initialize custom select plugin
            $('#filtered_venue_area').customselect();

            // Update Livewire when the value changes
            $('#filtered_venue_area').on('change', function () {
                let selectedValue = $(this).val();
            @this.set('filtered_venue_area', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#filtered_venue_area').customselect();
            });

            // filtered_venue -----------------------------------
            // Initialize custom select plugin
            $('#filtered_venue').customselect();

            // Update Livewire when the value changes
            $('#filtered_venue').on('change', function () {
                let selectedValue = $(this).val();
            @this.set('filtered_venue', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#filtered_venue').customselect();
            });
        });
    </script>
    <script>
        flatpickr("#start_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
        });

        flatpickr("#end_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
        });

        flatpickr("#filtered_start_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            // minDate: "today",
        });

        flatpickr("#filtered_end_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            // minDate: "today",
        });
    </script>

    <script>
        function initMyActionListTable() {
            var $table = $('#my_action_list');

            if ($table.length && $table.find('tbody tr').length > 0) {
                if ($.fn.DataTable.isDataTable('#my_action_list')) {
                    $table.DataTable().destroy();
                }
                $table.DataTable({
                    "responsive": true, "lengthChange": false, "autoWidth": false,
                    "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
                }).buttons().container().appendTo('#my_action_list_wrapper .col-md-6:eq(0)');
                $('#my_action_list_wrapper').show();
            } else {
                $('#my_action_list_wrapper').hide();
            }
        }

        document.addEventListener('livewire:load', function () {
            initMyActionListTable();

            Livewire.hook('message.sent', () => {
                if ($.fn.DataTable.isDataTable('#my_action_list')) {
                    $('#my_action_list').DataTable().destroy();
                }
            });

            Livewire.hook('message.processed', () => {
                initMyActionListTable();
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Handle delete button click
            $(document).on('click', '.action-event', function () {
                let eventUlid = $(this).data('id'); // Get the event ID from the data attribute
                let actionType = $(this).data('type'); // Get the action type from the data attribute
                let button = $(this); // Store the button element for later use
                let actionDescription = '';

                if(actionType === 0){
                    actionDescription = 'DECLINE';
                } else if(actionType === 1){
                    actionDescription = 'APPROVE';
                } else if(actionType === 2){
                    actionDescription = 'DELETE';
                }

                // Confirm action
                Swal.fire({
                    title: 'Are you sure you want to '+actionDescription+' this event?',
                    text: "This action cannot be undone..",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#50C878',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'No',
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send AJAX request
                        $.ajax({
                            url: '{{ route("action.event") }}',
                            method: 'POST',
                            data: {
                                event_ulid: eventUlid,
                                action_type: actionType,
                                _token: '{{ csrf_token() }}' // Add CSRF token for security
                            },
                            success: function (response) {

                                if (response.success) {
                                    Swal.fire({
                                        title: response.message,
                                        text: "This page will reload to fetch latest data.",
                                        icon: 'success',
                                        showCancelButton: false,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#354f9e',
                                        confirmButtonText: 'Noted',
                                        cancelButtonText: 'No, cancel!', // This will not be displayed
                                        allowOutsideClick: false, // Don't allow clicks outside the popup
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '<?= url('/'); ?>' + '/home';
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        title: response.message,
                                        text: "This page will reload.",
                                        icon: 'error',
                                        showCancelButton: false,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#354f9e',
                                        confirmButtonText: 'Noted',
                                        cancelButtonText: 'No, cancel!', // This will not be displayed
                                        allowOutsideClick: false, // Don't allow clicks outside the popup
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = '<?= url('/'); ?>' + '/home';
                                        }
                                    });
                                }

                                /*if (response.success) {
                                    // Remove the row from the table
                                    button.closest('tr').remove();
                                    alert(response.message); // Show success message
                                } else {
                                    alert(response.message); // Show error message
                                }*/
                            },
                            error: function (xhr) {
                                Swal.fire({
                                    title: "Error! Could not "+actionDescription+" event.",
                                    text: "This page will reload.",
                                    icon: 'error',
                                    showCancelButton: false,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#354f9e',
                                    confirmButtonText: 'Noted',
                                    cancelButtonText: 'No, cancel!', // This will not be displayed
                                    allowOutsideClick: false, // Don't allow clicks outside the popup
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        window.location.href = '<?= url('/'); ?>' + '/home';
                                    }
                                });
                                // alert('An error occurred. Please try again.'); // Show generic error message
                            }
                        });
                    }
                });
            });
        });
    </script>
</main>
