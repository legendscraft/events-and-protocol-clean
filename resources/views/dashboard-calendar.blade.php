<main>
    <title>{{env('APP_NAME')}} - Dashboard</title>
    <link rel="stylesheet" href="/assets/plugins/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/fullcalendar.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/toastr.min.css">
    {{--Custom Select--}}
    <link rel="stylesheet" href="/assets/plugins/customselect/css/jquery-customselect.css">
    <!-- Inline styling - only applies to the Facilitator select -->
    <style>
        .multiselect {
            /*width: 200px;*/
            width: 100%;
        }
        .selectBox {
            position: relative;
        }
        .selectBox select {
            width: 100%;
            font-weight: bold;
        }
        .overSelect {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
        }
        #checkboxes {
            display: none;
            border: 1px #dadada solid;
            /*border: 1px #aeb9d8 solid;*/
            /* For the facilitators select list */
            /*height: 30% !important;*/
            height: 170px !important;
            overflow-y: scroll !important;
            scrollbar-color: #d5b375 #5d72b1;
            /* For the facilitators select list */
        }
        #checkboxes label {
            display: block;
            box-shadow: 4px 2px 2px #dadada;
            padding: 4px;
        }
        #checkboxes label:hover {
            color: #FFFFFF;
            background-color: #cba052;
        }

        .info {
            display: inline-block;
            border: 1px solid #354f9e;
            border-radius: 50%;
            width: 15px;
            height: 15px;
            text-align: center;
            line-height: 15px;
            cursor: pointer;
            position: relative;
        }
    </style>
    <div>
        @if (session()->has('message'))
            <div class="alert {{session('alert-class')}} alert-dismissible fade show" role="alert">
                {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
    <div class="py-2 d-flex align-items-center justify-content-between flex-wrap">
        <div class="dropdown" style="margin-left: 5px;">
            <button class="btn btn-info d-inline-flex align-items-center me-2" id="createEventBtn" data-bs-toggle="modal" data-bs-target="#notification-modal">
                How do I create an event?
            </button>
        </div>
        <div id="weeklyTotalAttendeesContainer" class="dropdown" style="margin-left:auto; display:none;">
            {{-- <h6 style="padding:10px; border-radius:10px; background-color:#3b62d6; color:white;">Total Expected Guests This Week: <span id="weeklyTotalAttendees">0</span></h6> --}}
            <div class="alert alert-gray-200 d-inline-flex align-items-center me-1 shadow shadow-lg" aria-expanded="false">
                Total Guests Expected This Week: <span id="weeklyTotalAttendees" style="margin-left: 5px">0</span>
            </div>
        </div>
        <div id="totalAttendeesContainer" class="dropdown" style="margin-left:auto;">
            <div class="alert alert-gray-200 d-inline-flex align-items-center me-1 shadow shadow-lg" aria-expanded="false">
                <span id="totalAttendeesText"></span> <span id="totalAttendees" style="margin-left: 5px">0</span>
            </div>
        </div>
        <div class="dropdown" style="margin-left: auto;">
            <button class="btn btn-info d-inline-flex align-items-center me-2" id="filterBtn" data-bs-toggle="collapse" data-bs-target="#filterContainer" aria-expanded="false" aria-controls="filterContainer">
                <i class="fa fa-filter me-1"></i>
                Filter Calendar
            </button>
        </div>
    </div>

    <div class="collapse m-3" id="filterContainer">
        <div class="card card-body">
            <form id="filterForm">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="venueAreaSelect" class="form-label">Venue Area</label>
                        <select class="form-select" id="venueAreaSelect" name="venueArea">
                            <option value="">Select Venue Area</option>
                            @foreach($venueAreas as $venue_area)
                            <option value="{{ $venue_area->id }}">{{ $venue_area->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="venueSelect" class="form-label">Venue</label>
                        <select class="form-select" id="venueSelect" name="venue">
                            <option value="">Select Venue</option>
                            {{-- @foreach($venues as $venue)
                            <option data-location="{{ $venue->venue_area }}" value="{{ $venue->id }}">{{ $venue->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="datePicker" class="form-label">Date</label>
                        <input type="date" class="form-control" id="datePicker" name="date">
                    </div>
                </div>
                <div class="m-3" id="activeFiltersContainer">
                    <h5>Active Filters:</h5>
                    <ul id="activeFiltersList"></ul>
                </div>
                <button type="button" class="btn btn-primary" id="applyFilterBtn">Apply Filter</button>
                <button type="button" class="btn btn-secondary" id="resetFilterBtn">Reset Filters</button>
            </form>
        </div>
    </div>

    <div class="row mb-2" style="margin-left:10px; width:99%">
        <div class="col-12 col-xl-12">
            <div class="alert alert-warning alert-dismissible fade show m-0 flex-grow-1 d-flex align-items-center justify-content-center border border-warning border-2" role="alert" style="color: #8a6d3b;">
                    <span>
                        <strong>Please note: </strong>When selecting time for your event, remember to account for <span class="text-secondary">set up and set down</span> time.
                    </span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @if (session()->has('appliedCalendarFilters'))
        <div class="row mb-2" style="margin-left:10px; width:99%">
            <div class="col-12 col-xl-12">
                <div class="alert alert-info alert-dismissible fade show m-0 flex-grow-1 d-flex align-items-center justify-content-center border border-gray-300 border-1" role="alert">
                    <p class="small">
                        <strong>Applied Filter: </strong>
                        @if(session()->has('filteredVenueAreaName'))
                            Venue Location: <span class="text-info">{{session()->get('filteredVenueAreaName')}}</span>,
                        @endif
                        @if(session()->has('filteredVenueName'))
                            Venue: <span class="text-info">{{session()->get('filteredVenueName')}}</span>,
                        @endif
                        @foreach(session()->get('appliedCalendarFilters') as $key => $value)
                            @if($key === 'filtered_start_date_time')
                                Start Date/Time: <span class="text-success">{{date('jS M Y H:i A',strtotime($value))}}</span>,
                            @elseif($key === 'filtered_end_date_time')
                                End Date/Time: <span class="text-secondary">{{date('jS M Y H:i A',strtotime($value))}}</span>
                            @endif
                        @endforeach
                    </p>
                    {{--<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>--}}
                    <button class="btn btn-danger shadow-lg text-white font-weight-bolder btn-sm ml-3" wire:click="clearCalendarFilterSearch('')">
                        <i class="fa fa-eraser" aria-hidden="true"></i>
                        Clear Filter
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div class="row" style="margin-left:10px; width:99%">
        <div class="col-12 col-xl-12">
            <div class="mb-4">
                <div class="card border-0 shadow">

                    <!-- Notification Modal Content -->
                    <div class="modal fade" id="notification-modal" tabindex="-1" role="dialog" aria-labelledby="notification-modal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header booking-guide-modal-header">
                                    <h4 class="modal-title text-gray-200 h3" id="modal-title-notification">How to Create an Event!</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="py-3 booking-guide-modal-content-div">
                                        <p class="h5 text-gray-700">Before creating an event, you must submit a <span class="text-info">Request for Event Creation</span>.</p>
                                        <p class="h5 text-gray-500">Depending on venue, facilitation, and budget considerations, the request may require approval from the appropriate <span class="text-secondary">Approvers and Facilitators,</span> who are responsible for different event management aspects.</p>

                                        <p class="text-tertiary h4">Follow the steps below to create a request for an event:</p>
                                        <ol>
                                            <li>In the <span class="text-info">top right corner</span> of the calendar, set the display to <span class="text-info">Month, Week</span>, or <span class="text-info">Day View</span>.</li>
                                            <li>On your preferred day, click on the time when the event is to start. This will set the <span class="text-info">Start Time</span>.</li>
                                            <li>Fill in the required fields in the form and double-check that all details are correct.</li>
                                            <li>Submit the form for approval. If approved, your event will be added to the calendar.</li>
                                            <li>The system will send email notifications to you and other stakeholders.</li>
                                            <li>If you encounter any issues, refer to the <a id="displayUserManual" href="#" class="text-secondary">user manual</a>.</li>
                                        </ol>
                                        <iframe style="display:none;" id="userManualIframe" src="{{ asset('assets/pdfs/SUEventsManual.pdf') }}" width="100%" height="600px"></iframe>
                                    </div>
                                </div>
                                <div class="modal-footer" style="text-align: right;">
                                    <button type="button" class="btn btn-sm btn-danger text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                    <!-- Error Modal Content -->
                    <div class="modal fade" id="error-modal" tabindex="-1" role="dialog" aria-labelledby="modal-title-error" aria-hidden="true">
                        <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header bg-danger text-center border-bottom border-4 border-warning">
                                    <h4 class="modal-title text-gray-200 h4" id="modal-title-error">Error</h4>
                                </div>
                                <div class="modal-body text-black text-center">
                                    <div class="py-3">
                                        <p id="error-message" class="h4">Reservations cannot be made for past dates and times.</p>
                                        <small class="text-gray-600">Your selected date/time is as below:</small>
                                        <p id="error-date-time" class="h5 font-weight-bolder text-danger"></p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-danger text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Error Modal Content -->

                    <!-- Notification Modal Content -->
                    <div class="modal fade" wire:ignore.self id="modal-booking" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true" data-bs-backdrop="static">
                        <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header booking-instruction-modal-custom text-center">
                                    <h4 class="modal-title text-gray-200">Schedule an Event</h4>
                                </div>
                                <div class="modal-body">

                                    <div class="col-lg-12 my-3 my-lg-0 bg-white shadow border-0 rounded p-2 p-lg-2">
                                        <p class="text-center h5 text-info">You selected the event start date/time as: <span id="selected_start_time">Time</span></p>
                                        @if($venues->isEmpty()) <p class="text-center h4 text-danger">Please add a venue first to proceed</p> @endif
                                        <div class="chart-area" id="eventDiv" @if($venues->isEmpty()) style="display: none !important;" @endif>
                                            {{--<form wire:submit.prevent="submit" autocomplete="off">--}}
                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-danger"></div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <label for="campus">1. Select Campus *</label>
                                                    <select class="form-control mt-1" id="campus">
                                                        <option selected value="">Select...</option>
                                                        @foreach($campuses as $campus)
                                                            <option data-location="{{$campus->id}}" value="{{$campus->id}}">
                                                                {{$campus->name}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="small text-danger" id="campus_feedback" style="display: none;"></small>
                                                    <small class="small text-success" id="campus_description" style="display: none;"></small>
                                                </div>
                                                <div class="col-md-6 mb-1">
                                                    <label for="venue_type">2. Event Location *</label>
                                                    <select class="form-control mt-1" id="venue_type">
                                                        <option selected value="">Location...</option>
                                                    </select>
                                                    <small class="small text-info">Subject to the selected campus</small>
                                                    {{--<select class="form-control mt-1" id="event_type">
                                                        <option selected value="">Select...</option>
                                                        @foreach($venueTypes as $venueType)
                                                            @foreach($venueType->venueTypes as $venue_type)
                                                                <option data-location="{{$venue_type->id}}" value="{{$venue_type->id}}">
                                                                    {{$venue_type->name.' Venue, Campus: '.$venueType->name}}
                                                                </option>
                                                            @endforeach
                                                        @endforeach
                                                    </select>--}}
                                                </div>
                                            </div>

                                            <div role="separator" class="dropdown-divider border-2 border-warning"></div>

                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">

                                                    <label for="venue_area_new">3. Select Venue Area *</label>
                                                    <select class="form-control mt-1" id="venue_area_new">
                                                        <option selected value="">Select...</option>
                                                    </select>
                                                    <small class="small text-info">Subject to the selected campus</small>

                                                    {{--<label for="venue_area">3. Select Venue Area *</label>
                                                    <select class="form-control mt-1" id="venue_area">
                                                        <option selected value="">Select...</option>
                                                        @foreach($venueAreas as $venueArea)
                                                            <option data-location="{{$venueArea->id}}" value="{{$venueArea->id}}">
                                                                {{$venueArea->name}}
                                                            </option>
                                                        @endforeach
                                                    </select>--}}
                                                    <small class="small text-danger" id="venue_area_feedback" style="display: none;"></small>
                                                    <small class="small text-success" id="venue_area_description" style="display: none;"></small>
                                                </div>
                                                <div class="col-md-6 mb-1">
                                                    <label for="venue">4. Select Venue *</label>
                                                    <select class="form-control mt-1" id="venue">
                                                        <option selected data-location="" value="">Select...</option>
                                                    </select>
                                                    <small class="small text-info">Subject to the selected venue area</small>
                                                    {{--<select class="form-control mt-1" id="venue">
                                                        <option selected value="">Select...</option>
                                                        @foreach($venues as $venue)
                                                            <option data-location="{{$venue->id}}" value="{{$venue->id}}">
                                                                {{$venue->name.' | Capacity'.$venue->capacity}}
                                                            </option>
                                                        @endforeach
                                                    </select>--}}
                                                </div>
                                            </div>

                                            <div role="separator" class="dropdown-divider border-2 border-warning"></div>

                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <label for="event_category">5. Select Event Category *</label>
                                                    <select class="form-control mt-1" id="event_category">
                                                        <option selected value="">Select...</option>
                                                        @foreach($eventCategories as $eventCategory)
                                                            <option data-location="{{$eventCategory->id}}" value="{{$eventCategory->id}}">
                                                                {{$eventCategory->name}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="small text-danger" id="event_category_feedback" style="display: none;"></small>
                                                    <small class="small text-success" id="event_category_description" style="display: none;"></small>
                                                </div>
                                                <div class="col-md-6 mb-1">
                                                    <label for="event_sub_category">6. Select Event Subcategory *</label>
                                                    <select class="form-control mt-1 custom-select" id="event_sub_category">
                                                        <option selected value="">Select...</option>
                                                    </select>
                                                    <small class="small text-info">Subject to the selected event category</small>
                                                    {{--<select class="form-control mt-1" id="event_sub_category">
                                                        <option selected value="">Select...</option>
                                                        @foreach($eventSubCategories as $eventSubCategorie)
                                                            <option data-location="{{$eventSubCategorie->id}}" value="{{$eventSubCategorie->id}}">
                                                                {{$eventSubCategorie->name}}
                                                            </option>
                                                        @endforeach
                                                    </select>--}}
                                                </div>
                                            </div>

                                            <div role="separator" class="dropdown-divider border-2 border-warning"></div>

                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <label for="event_type">7. Select Event Timing *</label>
                                                    <select class="form-control mt-1" id="event_type">
                                                        <option selected value="">Select...</option>
                                                        @foreach($eventTypes as $eventType)
                                                            <option data-location="{{$eventType->id}}" value="{{$eventType->id}}">
                                                                {{$eventType->name}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="small text-info" id="about-event-timing">
                                                        What is a half day or full day event
                                                        <i class="fa fa-question-circle text-info" aria-hidden="true"></i>
                                                    </small>
                                                </div>

                                                <div class="col-md-6 mb-1">
                                                    <label for="event_owning_department">8. Select the Department Owning the Event *</label>
                                                    <select class="form-control mt-1 custom-select" id="event_owning_department">
                                                        <option selected value="">Select...</option>
                                                        @foreach($eventRequesterDepartments as $eventRequesterDepartment)
                                                            <option data-location="{{$eventRequesterDepartment->id}}" value="{{$eventRequesterDepartment->id}}">
                                                                {{$eventRequesterDepartment->dept_name}}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="small text-info">This is the department that owns the event</small>
                                                </div>
                                            </div>

                                            <div role="separator" class="dropdown-divider border-2 border-warning"></div>

                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-12 mb-1">
                                                    <div class="form-group">
                                                        <label for="title">9. Event Name *</label>
                                                        {{--<input --}}{{--wire:model="title"--}}{{-- class="form-control" id="title" type="text" placeholder="Event Name">--}}
                                                        <textarea class="form-control" placeholder="Event Name" id="title" rows="1" {{--wire:model="title"--}} ></textarea>
                                                    </div>
                                                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                                <div class="col-md-12 mb-1">
                                                    <div class="form-group">
                                                        <label for="purpose">10. Event Purpose or Description</label>
                                                        <textarea class="form-control" placeholder="Purpose or description..." id="purpose" rows="3" {{--wire:model="purpose"--}}></textarea>
                                                    </div>
                                                    @error('purpose') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <label for="vip_present">11. Has VIP</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input border-dark" {{--wire:model="vip_present"--}} type="checkbox" name="vip_present" id="vip_present" value="">
                                                        <label class="form-check-label" for="vip_present">
                                                            Tick here if this Event has VIP Guests
                                                        </label>
                                                    </div>
                                                    {{--<small class="small text-info" id="vip_feedback"></small>--}}

                                                    <small class="small text-info">You are required to upload a list of all invited guests.</small>
                                                    @error('vip_present') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                                <div class="col-md-6 mb-1">
                                                    <label for="is_recurring">12. Is it a Recurring event?</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input border-dark" {{--wire:model="vip_present"--}} type="checkbox" name="is_recurring" id="is_recurring" value="">
                                                        <label class="form-check-label" for="is_recurring">
                                                            Tick here if this Event is Recurring
                                                        </label>
                                                    </div>
                                                    {{--<small class="small text-info" id="vip_feedback"></small>--}}

                                                    <small class="small text-info" id="about-recurring-event">
                                                        What is a recurring event?
                                                        <i class="fa fa-question-circle text-info" aria-hidden="true"></i>
                                                    </small>
                                                    @error('is_recurring') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
{{--                                                 <div class="col-md-6 mb-1">--}}
{{--                                                    <label for="has_registration_fees">12. Has Registration Charges</label>--}}
{{--                                                    <div class="form-check">--}}
{{--                                                        <input class="form-check-input border-dark" wire:model="has_registration_fees" type="checkbox" name="has_registration_fees" id="has_registration_fees" value="">--}}
{{--                                                         <label class="form-check-label" for="has_registration_fees">--}}
{{--                                                            Tick here if this Event has Registration Fees has_registration_fees--}}
{{--                                                         </label>--}}
{{--                                                         <small class="small text-secondary" id="registration_fee_description" style="display: none;"></small>--}}
{{--                                                    </div>--}}
{{--                                                     @error('has_registration_fees') <div class="invalid-feedback">{{ $message }}</div> @enderror--}}
{{--                                                 </div>--}}
                                            </div>

                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                            <div class="alert alert-warning alert-dismissible fade show mt-2 border border-1 border-gray-300" role="alert">
                                                <small><strong>Please note: </strong>Ensure to account for set-up and set-down time when selecting time for your event.</small>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <div class="form-group">
                                                        <label for="start_date_time">{{--13.--}} 13. Event Start Date and Time *</label>
                                                        <input {{--wire:model="start_date_time"--}} class="form-control border-success" id="start_date_time" type="text" placeholder="Select Date and Time" disabled>
                                                    </div>
                                                    <small class="small text-info" id="about-event-start-date-time">
                                                        How do I change this value
                                                        <i class="fa fa-question-circle text-info" aria-hidden="true"></i>
                                                    </small>
                                                    @error('start_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                                <div class="col-md-6 mb-1">
                                                    <div class="form-group">
                                                        <label for="end_date_time text-danger">{{--14.--}} 14. Event End Date and Time *</label>
                                                        <input {{--wire:model="end_date_time"--}} class="form-control border-danger" id="end_date_time" type="text" placeholder="Select Date and Time">
                                                    </div>
                                                    @error('end_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <div class="form-group">
                                                        <label for="no_of_attendees">{{--15.--}} 15. Number of Attendees *</label>
                                                        <input {{--wire:model="no_of_attendees"--}} class="form-control" id="no_of_attendees" {{--onkeyup="checkRoomCapacity(this)"--}} type="number" min="1" placeholder="No of Attendees">
                                                    </div>
                                                    <small class="small text-danger" style="display: none;" id="attendees_feedback"></small>
                                                    @error('no_of_attendees') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>

                                                <div class="col-md-6 mb-1">
                                                    <label for="facilitator">{{--16.--}} 16. Facilitator of the Event</label>

                                                    {{-- ------------Multiple Select------------ --}}
                                                    <div class="multiselect form-group">
                                                        <div class="selectBox" onclick="showCheckboxes()">
                                                            <select class="form-control">
                                                                <option>Select...</option>
                                                            </select>
                                                            <div class="overSelect"></div>
                                                        </div>
                                                        <div id="checkboxes" class="rounded-bottom">
                                                            @foreach($facilitators as $facilitator)
                                                                <label class="m-2 pr-2 rounded" for="{{$facilitator->id}}">
                                                                    <input class="m-2" type="checkbox" id="{{$facilitator->id}}" />{{$facilitator->name.' - '.$facilitator->description}}
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    {{-- ------------Multiple Select------------ --}}

                                                    <small class="small text-info">Select if this event requires facilitation</small>
                                                </div>
                                            </div>
                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                            <div class="row mb-3 mt-3" style="display: none;">
                                                <div class="col-md-12 mb-1">
                                                    <div class="form-group">
                                                        <label for="listFacilitatorItems">17. Facilitator Items</label>
                                                        <div class="ul-custom">
                                                            <ul id="listFacilitatorItems"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{--<div class="row mb-3 mt-3">
                                                <div class="col-md-12 mb-1">
                                                    <button type="button" class="btn btn-sm btn-success text-white ms-auto" id="submitEvent">Submit</button>
                                                </div>
                                            </div>--}}
                                            {{--</form>--}}
                                        </div>
                                        {{-- <div style="display: none;" class="alert alert-danger text-center"></div> --}}
                                        <div id="error-message-container" style="display: none;" class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <span id="error-message-content"></span>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    </div>

                                    </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-danger text-white me-auto" data-bs-dismiss="modal" id="closeBookingModal">Close</button>
                                    @if($venues->isEmpty())
                                        <button type="button" class="btn btn-sm btn-success text-white" id="submitEvent" disabled>Submit</button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success text-white" id="submitEvent">Submit</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                    <!-- Notification Modal Content -->
                    <div class="modal fade" id="event-details-modal" tabindex="-1" role="dialog" aria-labelledby="event-details-modal" aria-hidden="true">
                        <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header booking-instruction-modal-custom text-center">
                                    <h4 class="modal-title text-gray-300">
                                        Event Name: <span id="event-details-modal-title" class="text-gray-200"></span>
                                    </h4>
                                </div>
                                <div class="row p-1">
                                    <div class="col-11 rounded-1 shadow-lg pt-3 event-details-banner-custom" style="margin: 0 auto;">
                                        <h1 class="h6 text-center event-details-banner-header-text-custom">The Event Details are as Below</h1>
                                        <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                        <div class="col-lg-12 p-2" wire:ignore>
                                            <div class="row">
                                                <div class="col-md-4 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Event Purpose: <span class="text-white" id="event-purpose"></span></p>
                                                </div>
                                                <div class="col-md-2 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Starts: <span class="text-white" id="eventStartTime"></span></p>
                                                    <p class="h6 text-warning">Ends: <span class="text-white" id="eventEndTime"></span></p>
                                                </div>
                                                <div class="col-md-2 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Total Attendees: <span class="text-white total-attendees"></span></p>
                                                    <p class="h6 text-warning">Has VIP?: <span class="text-white vip-present"></span></p>
                                                </div>
                                                <div class="col-md-3 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Venue Type: <span class="text-white venue-type"></span></p>
                                                    <p class="h6 text-warning">Venue: <span class="text-white venue" id="event-details-venue-name"></span></p>
                                                </div>
                                            </div>
                                            <div role="separator" class="dropdown-divider border-1 border-gray-400"></div>
                                            <div class="row">
                                                <div class="col-md-4 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Requested By: <span class="text-white requested-by"></span></p>
                                                    <p class="h6 text-warning">Event Department: <span class="text-white event-department"></span></p>
                                                </div>
                                                <div class="col-md-2 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Category: <span class="text-white event-category"></span></p>
                                                    <p class="h6 text-warning">Subcategory: <span class="text-white event-subcategory"></span></p>
                                                </div>
                                                <div class="col-md-2 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Event Type: <span class="text-white event-type"></span></p>
                                                    <p class="h6 text-warning">Venue Area: <span class="text-white venue-area"></span></p>
                                                </div>
                                                <div class="col-md-3 m-1 shadow-lg p-1">
                                                    <p class="h6 text-warning">Date Created: <span class="text-white date-created"></span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    @php
                                        $departmentId = Auth::user()->departments->pluck('id');
                                    @endphp

                                    @if(Auth::user()?->id === $this->event?->user_id ||  Auth::user()->hasRole('Admin') || ( Auth::user()->hasRole('HoD') && $departmentId === $this->event?->event_department))
                                        <button type="button" class="btn btn-sm btn-danger text-white " id="deleteEvent">Delete</button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-danger text-white " id="deleteEvent" disabled="disabled">Delete</button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-tertiary text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                    <div class="card-body text-center" style="margin-left:15px;" wire:ignore>
                        <h1>{{env('FRONT_PAGE_HEADER')}}</h1>
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>--}}
    <script src="/assets/plugins/flatpickr/js/flatpickr.js"></script>
    <script src="/assets/plugins/full-calendar/js/jquery.min.js"></script>
    <script src="/assets/plugins/full-calendar/js/moment.min.js"></script>
    <script src="/assets/plugins/full-calendar/js/fullcalendar.js"></script>
    <script src="/assets/plugins/full-calendar/js/toastr.min.js"></script>
    {{--Custom Select--}}
    <script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>
    <script>
        $.ajax({
        // Your AJAX request configuration here
        success: function(response) {
            if(response.error) {
                $('#error-message').text(response.message).show();
            } else {
                // Handle success
            }
        },
        error: function(xhr, status, error) {
            // Handle error if needed
        }
    });

    </script>
    <script>
        $(document).ready(function() {
            $('#venueAreaSelect').change(function() {
                var venueAreaId = $(this).val();
                var venues = @json($venues);

                $('#venueSelect').empty();
                $('#venueSelect').append('<option value="">Select Venue</option>');

                if (venueAreaId) {
                    var filteredVenues = venues.filter(function(venue) {
                        return venue.venue_area == venueAreaId;
                    });
                    console.log(filterVenues);
                    filteredVenues.forEach(function(venue) {
                        $('#venueSelect').append('<option value="' + venue.id + '">' + venue.name + '</option>');
                    });
                }
            });
        });

    </script>
    <script>

        $(document).ready(function() {
            $("#event_owning_department").customselect();
            $('#notification-modal').modal('show');

            $("#displayUserManual").click(function(event) {
                event.preventDefault(); // Prevent default anchor behavior
                $("#userManualIframe").toggle(); // Show the iframe
            });
        });

        document.getElementById('campus').addEventListener('change', function() {
            var selectedCampus = this.options[this.selectedIndex].getAttribute('data-location');
            fetchChildren(selectedCampus, 1);
        });

        /*document.getElementById('venue_area').addEventListener('change', function() {
            var selectedVenueArea = this.options[this.selectedIndex].getAttribute('data-location');
            fetchChildren(selectedVenueArea, 2);
        });*/

        document.getElementById('venue_area_new').addEventListener('change', function() {
            var selectedVenueArea = this.options[this.selectedIndex].getAttribute('data-location');
            fetchChildren(selectedVenueArea, 2);
        });

        document.getElementById('event_category').addEventListener('change', function() {
            var selectedEventCategory = this.options[this.selectedIndex].getAttribute('data-location');
            fetchChildren(selectedEventCategory, 3);
        });

        function fetchChildren(parent, type){
            $.ajax({
                url: '/fetch-children',
                type: 'POST',
                data: {
                    "_token": "{{ csrf_token() }}",
                    parent: parent,
                    type: type,
                },
                success: function(response) {
                    // Handle the responses
                    // If the parent is a campus
                    if(type == 1){
                        document.getElementById('campus_description').style.display = 'block';
                        document.getElementById('campus_description').innerHTML = response.description;
                        var selectList = document.getElementById("venue_type");
                        var selectListII = document.getElementById("venue_area_new");
                        var selectListIII = document.getElementById("venue");
                        // If the selected Campus has no Venue Types
                        if(response.status == 0){
                            // Clear the existing options in the select list
                            selectList.innerHTML = '';
                            selectListII.innerHTML = '';
                            selectListIII.innerHTML = '';

                            document.getElementById('campus_feedback').style.display = 'block';
                            document.getElementById('campus_feedback').innerHTML = response.message;
                        }else{
                            var data = JSON.parse(response.message);
                            var dataII = JSON.parse(response.venue_areas);

                            // Clear the existing options in the select list
                            selectList.innerHTML = '';
                            selectListII.innerHTML = '';
                            selectListIII.innerHTML = '';

                            // For Venue Types (Locations)
                            // Initialize with a default option
                            var defaultVenueTypeOption = document.createElement("option");
                            defaultVenueTypeOption.value = '';
                            defaultVenueTypeOption.text = 'Select Venue Location';
                            selectList.appendChild(defaultVenueTypeOption);

                            data.forEach(function(item) {
                                var option = document.createElement("option");
                                option.value = item.id;
                                option.text = item.name;
                                selectList.appendChild(option);
                            });

                            // For Venue Areas
                            // Initialize with a default option
                            var defaultVenueAreaOption = document.createElement("option");
                            defaultVenueAreaOption.value = '';
                            defaultVenueAreaOption.text = 'Select Venue Area Location';
                            defaultVenueAreaOption.setAttribute('data-location', '');
                            selectListII.appendChild(defaultVenueAreaOption);
                            console.log(dataII);

                            dataII.forEach(function(item) {
                                var option = document.createElement("option");
                                option.value = item.id;
                                option.text = item.name;
                                console.log(option.text);
                                option.setAttribute('data-location', item.id);
                                selectListII.appendChild(option);
                            });
                            document.getElementById('campus_feedback').style.display = 'none';
                            document.getElementById('campus_feedback').innerHTML = '';
                        }
                    }

                    // If the parent is a venue area
                    if(type == 2){
                        document.getElementById('venue_area_description').style.display = 'block';
                        document.getElementById('venue_area_description').innerHTML = response.description;
                        var selectList = document.getElementById("venue");
                        if(response.status == 0){
                            // Clear the existing options in the select list
                            selectList.innerHTML = '';

                            document.getElementById('venue_area_feedback').style.display = 'block';
                            document.getElementById('venue_area_feedback').innerHTML = response.message;
                        }else{
                            var data = JSON.parse(response.message);

                            // Clear the existing options in the select list
                            selectList.innerHTML = '';

                            data.forEach(function(item) {

                                // Info about capacity and approval requirements
                                var requires_approval = 'No';
                                if(item.requires_approval == 1){
                                    requires_approval = 'Yes';
                                }
                                // document.getElementById('venue_feedback').style.display = 'block';
                                // document.getElementById('venue_feedback').innerHTML = 'Capacity: '+item.capacity+' | Requires Approval: '+requires_approval;

                                var option = document.createElement("option");
                                option.value = item.id;
                                // option.text = item.name;
                                // Set data-location attribute
                                option.setAttribute('data-location', item.capacity);
                                option.text = item.name+ ' | Capacity: ' +item.capacity+' | Requires Approval: '+requires_approval;
                                selectList.appendChild(option);
                            });
                            document.getElementById('venue_area_feedback').style.display = 'none';
                            document.getElementById('venue_area_feedback').innerHTML = '';
                        }
                    }

                    // If the parent is an event category
                    if(type == 3){
                        document.getElementById('event_category_description').style.display = 'block';
                        document.getElementById('event_category_description').innerHTML = response.description;
                        var selectList = document.getElementById("event_sub_category");
                        if(response.status == 0){
                            // Clear the existing options in the select list
                            selectList.innerHTML = '';

                            document.getElementById('event_category_feedback').style.display = 'block';
                            document.getElementById('event_category_feedback').innerHTML = response.message;
                        }else{
                            var data = JSON.parse(response.message);

                            // Clear the existing options in the select list
                            selectList.innerHTML = '';

                            data.forEach(function(item) {
                                var option = document.createElement("option");
                                option.value = item.id;
                                option.text = item.name;
                                selectList.appendChild(option);
                            });
                            // $("#event_sub_category").customselect();
                            document.getElementById('event_category_feedback').style.display = 'none';
                            document.getElementById('event_category_feedback').innerHTML = '';
                        }
                    }

                },
                error: function(xhr, status, error) {
                    // Handle errors
                    /*
                    console.log('Status:', status); // Log the status of the error
                    console.log('Error:', error);   // Log the error message
                    console.log('Response Text:', xhr.responseText); // Log the response text
                    console.log('Response Text:', xhr.responseJSON.message); // Log the response text
                    */
                }
            }).done(function() {
                //
            });
        }
    </script>
    {{-- Select child based on the selected parent --}}
    <script>
        // The blur event is triggered when an element loses focus
        document.getElementById('no_of_attendees').addEventListener('blur', function() {
            // Number of attendees
            var noOfAttendees = document.getElementById('no_of_attendees').value;
            noOfAttendees = parseInt(noOfAttendees);
            // The selected venue
            var selectedOption = document.getElementById('venue').querySelector('option:checked');
            console.log(selectedOption);
            // Get the capacity of the selected venue
            var selectedVenueCapacity = selectedOption.getAttribute('data-location');
            // If the venue is not selected
            if (selectedVenueCapacity.length === 0){
                document.getElementById('attendees_feedback').style.display = 'block';
                document.getElementById('attendees_feedback').innerHTML = 'Please select a venue';
            }
            else{
                // Parse the venue capacity value
                selectedVenueCapacity = parseInt(selectedVenueCapacity);
                // Check if the number of attendees exceeds the venue capacity
                if(noOfAttendees > selectedVenueCapacity){
                    document.getElementById('attendees_feedback').style.display = 'block';
                    document.getElementById('attendees_feedback').innerHTML = 'The number of attendees exceeds venue capacity.';
                }else{
                    // Check if the room utilization is less than 50%
                    var roomUtilization = (noOfAttendees/selectedVenueCapacity) * 100;
                    if(roomUtilization < 50){
                        document.getElementById('attendees_feedback').style.display = 'block';
                        document.getElementById('attendees_feedback').innerHTML = 'Your venue utilization is '+roomUtilization.toFixed(2)+'%, consider using a smaller venue.';
                    }else{
                        document.getElementById('attendees_feedback').style.display = 'none';
                        document.getElementById('attendees_feedback').innerHTML = '';
                    }
                }
            }
        });


        // To be removed - 2024-04-07 @lkasera
        /*document.getElementById('venue').addEventListener('change', function() {
            var selectedLocation = this.options[this.selectedIndex].getAttribute('data-location');
            // Now you can use the selectedLocation value for your JavaScript action
            console.log('Selected Location:', selectedLocation);

            var externalVenueDetailsDiv = document.getElementById("externalVenueDetailsDiv");
            if(selectedLocation == 1){
                externalVenueDetailsDiv.style.display = "block";
            }else{
                externalVenueDetailsDiv.style.display = "none";
            }

        });*/
    </script>
    <script>
        function filterVenues() {
            var selectedLocation = document.getElementById('venueType').value;
            var venueDropdown = document.getElementById('venue');
            var venueOptions = venueDropdown.getElementsByTagName('option');

            if (selectedLocation !== '') {
                venueDropdown.style.display = 'block';
            } else {
                venueDropdown.style.display = 'none';
                return;
            }

            for (var i = 0; i < venueOptions.length; i++) {
                var location = venueOptions[i].getAttribute('data-location');
                if (location !== selectedLocation) {
                    venueOptions[i].style.display = 'none';
                } else {
                    venueOptions[i].style.display = 'block';
                }
            }
        }
    </script>
    <script>
        var expanded = false;

        function showCheckboxes() {
            var checkboxes = document.getElementById("checkboxes");
            if (!expanded) {
                checkboxes.style.display = "block";
                expanded = true;
            } else {
                checkboxes.style.display = "none";
                expanded = false;
            }
        }
    </script>
    <script>
        // Add event listener to handle checkbox changes
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('checkboxes').addEventListener('change', function (event) {
                if (event.target.type === 'checkbox') {
                    var checkedCheckboxes = document.querySelectorAll('#checkboxes input[type="checkbox"]:checked');
                    var checkedValues = Array.from(checkedCheckboxes).map(checkbox => checkbox.id);
                    console.log(checkedValues); // Log the IDs of checked checkboxes

                    // Loop through the checkedValues array
                    checkedValues.forEach(function (value) {
                        // alert(value);
                    });

                    var SITEURL = '{{ url('/') }}';
                    $.ajax({
                        url: SITEURL + "/register-facilitator",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            checkedValues: checkedValues,
                        },
                        type: "POST",
                        success: function (res) {
                            console.log(res);
                        }
                    });

                }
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
    </script>
    <script>
        $('#modal-booking').on('hidden.bs.modal', function () {
            $("#error-message-container").hide();
            $("#error-message-content").text('');
        });
    </script>
    <script>
        $(document).ready(function () {

            $("#displayModalBtn").click(function(){
                $('#notification-modal').modal('show');
            });

            $("#vip_present").change(function() {
                if (this.checked) {
                    $("#vip_feedback").html("You are required to upload a list of the VIP guests.");
                }else{
                    $("#vip_feedback").html("");
                }
            });


            // $("#has_registration_fees").change(function() {
            //     if (this.checked) {
            //         document.getElementById('registration_fee_description').style.display = 'block';
            //         document.getElementById('registration_fee_description').innerHTML = 'Ensure to provide the details as you finalize your event request';
            //     }else{
            //         document.getElementById('registration_fee_description').style.display = 'none';
            //         document.getElementById('registration_fee_description').innerHTML = '';
            //     }
            // });

            var SITEURL = '<?=url('/');?>';
            var eventColor = '#354f9e';

            var calendar = $('#calendar').fullCalendar({
            events: function(start, end, timezone, callback) {
                    $.ajax({
                        url: SITEURL + "/fullcalendar",
                        data: {
                            venueArea: $("#venueAreaSelect").val(),
                            venue: $("#venueSelect").val(),
                            date: $("#datePicker").val()
                        },
                        success: function(data) {
                            var filteredEvents = data.filter(shouldDisplayEvent);

                            // Calculate total attendees for the current week
                            var weeklyTotalAttendees = 0;
                            var startOfWeek = moment(start).startOf('week');
                            var endOfWeek = moment(end).endOf('week');

                            filteredEvents.forEach(function(event) {
                                var eventStart = moment(event.start);
                                if (event.no_of_attendees && eventStart.isBetween(startOfWeek, endOfWeek, null, '[]')) {
                                    weeklyTotalAttendees += event.no_of_attendees;
                                }
                            });

                            // Update the total attendees container
                            $('#weeklyTotalAttendees').text(weeklyTotalAttendees);
                            callback(filteredEvents);
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            console.error("Error fetching events: ", textStatus, errorThrown);
                        }
                    });
                },
                defaultView: 'agendaWeek', // agendaDay
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaWeek,agendaDay'
                },
                titleFormat: 'ddd, Do MMM YYYY',
                slotDuration: '00:05:00',
                slotLabelInterval: '00:05:00',
                timezone: 'local',
                axisFormat: 'HH:mm',
                displayEventTime: true,
                editable: false,
                allowCalEventOverlap: true,
                selectable: true,
                selectHelper: true,
                // Set start day at 6AM instead of midnight
                minTime: "00:00:00",
                maxTime: "23:59:00",
                // Event properties
                slotEventOverlap: true,
                eventBorderColor: '#cba052',
                eventTextColor: 'white',
                // eventBackgroundColor: '#ff0000',

                // Detect day click
                /*dayClick: function(date, jsEvent, view) {
                    alert('You clicked on: ' + date.format('YYYY-MM-DD'));
                },*/

                // Detect when the view changes (month, week, day)
                viewRender: function(view, element) {
                    var start = view.intervalStart.format('YYYY-MM-DD HH:mm:ss');
                    var end = view.intervalEnd.format('YYYY-MM-DD HH:mm:ss');
                    var attendeesText = '';


                    fetchEventsPerSelection(start, end);

                    if (view.name === 'month') {
                        // alert('You switched to the Month view.\nStart: ' + start + '\nEnd: ' + end);
                        // attendeesText = 'Total Attendees for the Month: [Start: '+ start +' End: '+ end +']';

                        attendeesText = 'Total Guests for the Month: ';
                    } else if (view.name === 'agendaWeek') {
                        // alert('You switched to the Week view.\nStart: ' + start + '\nEnd: ' + end);
                        // attendeesText = 'Total Attendees for the Week: [Start: '+ start +' End: '+ end +']';

                        attendeesText = 'Total Guests for the Week: ';
                    } else if (view.name === 'agendaDay') {
                        // alert('You switched to the Day view.\nStart: ' + start + '\nEnd: ' + end);
                        // attendeesText = 'Total Attendees for the Day: [Start: '+ start +' End: '+ end +']';

                        attendeesText = 'Total Guests for the Day: ';
                    }

                    $("#totalAttendeesText").text(attendeesText);
                },

                // On rendering all events
                eventRender: function (event, element, view) {
                    // console.log(event.hod_approved);
                    if (event.allDay === 'true') {
                        event.allDay = true;
                    } else {
                        event.allDay = false;
                    }
                },
                // eventBackgroundColor: '#ff0000',
                eventBackgroundColor: eventColor,
                // Selecting an empty slot on the calendar
                select: function (start, end, allDay) {
                    var now = new Date(); // Get current date and time
                    if (start < now) {
                        // If selected start time is in the past
                        var options = {
                            weekday: 'short', year: 'numeric', month: 'short', day: 'numeric',
                            hour: '2-digit', minute: '2-digit', second: '2-digit', timeZoneName: 'short'
                        };
                        var formattedDate = start.toLocaleString('en-US', options) + " (East African Time)";
                        $('#error-date-time').text(formattedDate); // Display formatted date in the error modal
                        $('#error-modal').modal('show'); // Show error modal
                        return false; // Prevent selection
                    }

                    // Begin the form modal -----------------------------------
                    $('#modal-booking').modal('show');
                    $("#start_date_time").val($.fullCalendar.formatDate(start, "DD-MM-Y HH:mm:ss"));
                    // $("#selected_start_time").html($.fullCalendar.formatDate(end, "DD-MM-Y HH:mm:ss"));
                    $("#selected_start_time").html($.fullCalendar.formatDate(start, "DD-MM-Y HH:mm:ss"));

                    $("#closeBookingModal").click(function(){
                        // calendar.fullCalendar('unselect');
                    });
                    // End the form modal -----------------------------------

                    // THis option does not remove previous click events - OLD - 2024-08-26 (should be removed)
                    // $("#submitEvent").click(function(){

                    // Ensure the submit event is attached only once - NEW
                    // The off() removes any previous click events before attaching a new one, ensuring that only one click handler is active.
                    $("#submitEvent").off('click').on('click', function() {

                        // start = $.fullCalendar.formatDate(start, "Y-MM-DD");
                        // end = $.fullCalendar.formatDate(end, "Y-MM-DD");

                        var campus = document.getElementById('campus').value;

                        var venue_type = document.getElementById('venue_type').value;

                        // var venue_area = document.getElementById('venue_area').value;
                        var venue_area = document.getElementById('venue_area_new').value;
                        var venue = document.getElementById('venue').value; // Getting the value only

                        // The selected venue
                        var selected_venue_option = document.getElementById('venue').querySelector('option:checked');

                        // Get the capacity of the selected venue
                        var selected_venue_capacity_value = 0;
                        var selected_venue_capacity = selected_venue_option.getAttribute('data-location');
                        if(selected_venue_capacity){
                            if (selected_venue_capacity.length > 0){
                                selected_venue_capacity_value = parseInt(selected_venue_capacity);
                            }
                        }

                        var event_category = document.getElementById('event_category').value;
                        var event_sub_category = document.getElementById('event_sub_category').value;

                        var event_type = document.getElementById('event_type').value;
                        var event_owning_department = document.getElementById('event_owning_department').value;

                        var title = document.getElementById('title').value;
                        var purpose = document.getElementById('purpose').value;

                        var vip_present = 0;
                        if (document.getElementById('vip_present').checked) {
                            vip_present = 1;
                        }
                        var is_recurring = 0;
                        if (document.getElementById('is_recurring').checked) {
                            is_recurring = 1;
                        }

                        // var has_registration_fees = 0;
                        // if (document.getElementById('has_registration_fees').checked) {
                        //     has_registration_fees = 1;
                        // }

                        var start = document.getElementById('start_date_time').value;
                        var end = document.getElementById('end_date_time').value;

                        var no_of_attendees = document.getElementById('no_of_attendees').value;
                        var no_of_attendees_value = 0;
                        if (no_of_attendees.length > 0){
                            no_of_attendees_value = parseInt(no_of_attendees);
                        }

                        console.log('Unique ID');
                        console.log(generateUniqueID());

                        $.ajax({
                            url: SITEURL + "/fullcalendarAjax",
                            data: {
                                "_token": "{{ csrf_token() }}",
                                /*title:$("#title").val(),
                                purpose: $("#purpose").val(),
                                venue: $("#venue").val(),
                                externalVenueDetails: $("#externalVenueDetails").val(), // Optional
                                vip_present: $("#vip_present").val(),
                                start: $("#start_date_time").val(),
                                end: $("#end_date_time").val(),
                                no_of_attendees: $("#no_of_attendees").val(),*/

                                /*--------revamped---------*/
                                campus: campus,
                                venue_type: venue_type,
                                venue_area: venue_area,
                                venue: venue,
                                event_category: event_category,
                                event_sub_category: event_sub_category,
                                event_type: event_type,
                                event_owning_department: event_owning_department,
                                title: title,
                                purpose: purpose,
                                vip_present: vip_present,
                                is_recurring: is_recurring,
                                // has_registration_fees: has_registration_fees,
                                start: start,
                                end: end,
                                no_of_attendees_value: no_of_attendees_value,
                                selected_venue_capacity_value: selected_venue_capacity_value,
                                /*--------revamped---------*/

                                type: 'add'
                            },
                            type: "POST",
                            success: function (data) {
                                if (data.error) {
                                    if (data.type === 'overlap') {
                                        // Display the specific overlapping error message
                                        $("#error-message-content").text(data.message);
                                        $("#error-message-container").show();
                                        displayNotification(data.message);
                                    } else {
                                        console.error("Error:", data.message);
                                        displayNotification(data.message);
                                    }
                                    // displayMessage("Error: " + data.message);
                                } else {
                                    // Handle success scenario
                                    // displayMessage(data.message);
                                    document.getElementById("submitEvent").style.display = 'none';

                                    console.log(data);

                                    // Check if approved is TRUE for venues that require no approval...
                                    // ...and for events that require no facilitation
                                    if(data.approved){

                                        Swal.fire({
                                            title: 'Your event has been created directly on the calendar without requiring approval.',
                                            html: ` <div class="alert alert-success alert-dismissible fade show mt-2" role="alert" style="border: 1px solid #C1E1C1; text-align: justify !important;">
                                                      This is because you selected a venue that <strong>DOES NOT</strong> require an approval.</div> <strong>Check the time slot below on the calendar:</strong> <br/>Start: `+data.start+` <br/>End: `+data.end,
                                            icon: 'success',
                                            showCancelButton: false,
                                            confirmButtonColor: '#3085d6',
                                            cancelButtonColor: '#354f9e',
                                            confirmButtonText: 'Noted',
                                            cancelButtonText: 'No, cancel!', // This will not be displayed
                                            allowOutsideClick: false, // Don't allow clicks outside the popup
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = '<?=url('/');?>'+'/dashboard';
                                            }
                                        });

                                       // window.location.href = '<?=url('/');?>'+'/dashboard';
                                    } else {

                                        Swal.fire({
                                            icon: "success",
                                            title: 'Event Details Saved Successfully!',
                                            html: `  <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert" style="border: 1px solid #f0ad4e; background-color: #fcf8e3; color: #8a6d3b; text-align: justify !important;">
                                                      <strong>Please note: </strong> Submitting your event details is the first step, and it DOES NOT guarantee or imply a successful booking. Further approval steps will be taken as required for your request.</div>`,
                                            showCancelButton: false,
                                            confirmButtonColor: "#3085d6",
                                            cancelButtonColor: "#d33",
                                            // confirmButtonText: "Ok, finalize your event booking",
                                            confirmButtonText: "Click Here to Finalize Your Booking",
                                            allowOutsideClick: false, // Prevent clicking outside the popup to close it
                                            didClose: () => {
                                                // This callback will be triggered when the popup is closed (including outside clicks)
                                                // manage-event
                                                window.location.href = '<?= url('/'); ?>' + '/manage-event/' + data.ulid;
                                            }
                                        }).then((result) => {
                                            if (!result.isConfirmed) {
                                                // If the user did not confirm, redirect after 1.5 seconds
                                                setTimeout(function () {
                                                    window.location.href = '<?= url('/'); ?>' + '/manage-event/' + data.ulid;
                                                }, 1500);
                                            } else {
                                                // If the user confirmed, redirect immediately
                                                window.location.href = '<?= url('/'); ?>' + '/manage-event/' + data.ulid;
                                            }
                                        });

                                        displayMessage("Event Created Successfully");
                                        calendar.fullCalendar('renderEvent',
                                            {
                                                id: data.id,
                                                title: title,
                                                start: start,
                                                end: end,
                                                allDay: allDay
                                            }, true);
                                        calendar.fullCalendar('unselect');

                                    }
                                }
                            },
                            error: function (error) {
                                // Handle the error here
                            },
                            complete: function () {
                                // This block will be executed regardless of success or failure
                                console.log("Request completed");
                            }
                        });
                    })
                },
                // Dragging an event - this has been deactivated
                eventDrop: function (event, delta) {
                    // alert('Dragged');
                    // var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD");
                    var start = $.fullCalendar.formatDate(event.start, "DD-MM-Y HH:mm:ss");
                    // var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD");
                    var end = $.fullCalendar.formatDate(event.end, "DD-MM-Y HH:mm:ss");
                    $.ajax({
                        url: SITEURL + '/fullcalendarAjax',

                        data: {
                            "_token": "{{ csrf_token() }}",
                            title: event.title,
                            start: start,
                            end: end,
                            id: event.id,
                            type: 'update'
                        },
                        type: "POST",
                        success: function (response) {
                            displayMessage("Event Updated Successfully");
                        }
                    });
                },
                eventClick: function (event) {
                    // Populate the modal with event details
                    $("#eventStartTime").html($.fullCalendar.formatDate(event.start, "DD-MM-Y HH:mm:ss"));
                    $("#eventEndTime").html($.fullCalendar.formatDate(event.end, "DD-MM-Y HH:mm:ss"));
                    $("#event-details-modal-title").html(event.title || "No Title");
                    $("#event-details-venue-name").html(event.venue_name || "Not specified");
                    $(".total-attendees").text(event.no_of_attendees || "N/A");
                    $("#event-purpose").text(event.purpose || "N/A");
                    $(".vip-present").text(event.vip_present ? "Yes" : "No");
                    $(".venue-type").text(event.venue_type_name || "N/A");
                    $(".event-category").text(event.event_category_name || "N/A");
                    $(".event-subcategory").text(event.event_sub_category_name || "N/A");
                    $(".event-type").text(event.event_type_name || "N/A");
                    $(".venue-area").text(event.venue_area_name || "N/A");
                    $(".requested-by").text(event.user_name || "N/A");
                    $(".event-department").text(event.event_department_name || "N/A");
                    $(".date-created").text(event.created_at ? new Date(event.created_at).toLocaleString() : "N/A");

                    // Show the event details modal
                    $('#event-details-modal').modal('show');

                    // var deleteMsg = confirm("Do you really want to delete?");
                    // if (deleteMsg) {
                    $("#deleteEvent").click(function(){


                        Swal.fire({
                            title: 'Are you sure you want to delete this?',
                            text: "This action cannot be undone..",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#e03c31',
                            cancelButtonColor: '#354f9e',
                            confirmButtonText: 'Yes, delete it!',
                            cancelButtonText: 'No, cancel!',
                        }).then((result) => {
                            if (result.isConfirmed) {
                            @this.call('deleteEventRequest'); // Call the Livewire method to delete the event
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'Delete operation was successful. You will be redirected to the dashboard shortly.',
                                    icon: 'success',
                                    timer: 30000, // Display success message for 30 seconds
                                    timerProgressBar: true,
                                    willClose: () => {
                                        window.location.href = '/dashboard'; // Redirect to the dashboard
                                    }
                                });
                            }
                        });

                        /*var deleteMsg = confirm("Do you really want to delete?");
                        if (deleteMsg) {
                            $.ajax({
                                type: "POST",
                                url: SITEURL + '/fullcalendarAjax',
                                data: {
                                    id: event.id,
                                    type: 'delete'
                                },
                                success: function (response) {
                                    calendar.fullCalendar('removeEvents', event.id);
                                    displayMessage("Event Deleted Successfully");
                                }
                            });
                        }*/
                    })
                },
                // On mouse hover over an event
                eventMouseover: function( event, jsEvent, view ) {
                    // alert('Mouse');
                },
                // On mouse out of an event
                eventMouseout: function( event, jsEvent, view ) {
                    // alert('Mouse out');
                },
            });
            function shouldDisplayEvent(event) {
                var selectedVenueArea = $("#venueAreaSelect").val();
                var selectedVenue = $("#venueSelect").val();
                var selectedDate = $("#datePicker").val();

                var eventDate = new Date(event.start).toISOString().split('T')[0];
                var eventVenueArea = event.venue_area || '';
                var eventVenue = event.venue || '';

                var dateMatch = !selectedDate || eventDate === selectedDate;
                var venueAreaMatch = !selectedVenueArea || eventVenueArea.toString() === selectedVenueArea;
                var venueMatch = !selectedVenue || eventVenue.toString() === selectedVenue; // Convert eventVenue to string

                return dateMatch && venueAreaMatch && venueMatch;
            }

            $("#applyFilterBtn").click(function() {
                $('#calendar').fullCalendar('refetchEvents');
                displayActiveFilters();
            });

            $("#resetFilterBtn").click(function() {
                $("#venueAreaSelect").val('');
                $("#venueSelect").val('');
                $("#datePicker").val('');

                $('#calendar').fullCalendar('refetchEvents');

                displayActiveFilters();
            });

            function displayActiveFilters() {
                var selectedVenueArea = $("#venueAreaSelect option:selected").text();
                var selectedVenue = $("#venueSelect option:selected").text();
                var selectedDate = $("#datePicker").val();

                var activeFilters = [];

                if (selectedVenueArea && selectedVenueArea !== "Select Venue Area") {
                    activeFilters.push("Venue Area: " + selectedVenueArea);
                }
                if (selectedVenue && selectedVenue !== "Select Venue") {
                    activeFilters.push("Venue: " + selectedVenue);
                }
                if (selectedDate) {
                    activeFilters.push("Date: " + selectedDate);
                }

                var activeFiltersList = $("#activeFiltersList");
                activeFiltersList.empty();

                if (activeFilters.length > 0) {
                    activeFilters.forEach(function(filter) {
                        activeFiltersList.append("<li>" + filter + "</li>");
                    });
                } else {
                    activeFiltersList.append("<li>No active filters</li>");
                }
            }
        });

        function displayMessage(message) {
            toastr.success(message, 'Event');
        }

        function displayNotification(message){
            const notyf = new Notyf({
                position: {
                    x: 'right',
                    y: 'top',
                },

                types: [
                    {
                        type: 'danger',
                        background: '#ff0505',
                        icon: {
                            className: 'fas fa-info-circle',
                            tagName: 'span',
                            color: '#fff'
                        },
                        dismissible: true
                    }
                ]
            });
            notyf.open({
                type: 'danger',
                message: message,
                duration: 5000
            });
        }

        /*-------------Begin Generate a Random and Unique Alphanumeric ID--------------*/
        // The purpose of this section is to prevent the event request sent to the server from being saved more than once

        // Guarantee uniqueness across different sessions or operations
        // The unique ID is based on the current timestamp combined with a random alphanumeric string.
        function generateUniqueID() {
            const timestamp = Date.now().toString(36); // Converts the current time to a base-36 string
            const randomPart = generateRandomID(8); // Generates a random alphanumeric part
            return timestamp + randomPart;
        }

        function generateRandomID(length) {
            // All uppercase letters, lowercase letters, and numbers
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = '';
            const charactersLength = characters.length;

            for(let i = 0; i < length; i++) {
                // Math.random(): Generates a random number between 0 and 1.
                // Math.floor(): Converts the random number to a whole number, and it's used to pick a random character from the characters string.
                // length: Defines the length of the generated ID
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
            }

            return result;
        }

        /*-------------End Generate a Random and Unique Alphanumeric ID----------------*/

        function fetchEventsPerSelection(selectionStart, selectionEnd){
            var SITEURL = '<?=url('/');?>';
            $.ajax({
                url: SITEURL + '/fetch-events-per-selection', // Update with your endpoint
                type: "POST",
                data: {
                    "_token": "{{ csrf_token() }}",
                    startDate: selectionStart, // Start date of the selected view
                    endDate: selectionEnd // End date of the selected view
                },
                success: function (response) {
                    // alert(response.no_of_attendees);
                    // console.log(response); // Handle response data
                    $("#totalAttendees").text(response.no_of_attendees);
                },
                error: function (xhr, status, error) {
                    // console.error("Error fetching events:", error);
                    // return "Error fetching events:";
                    $("#totalAttendees").text("Error fetching events:");
                }
            });
        }
    </script>
</main>
