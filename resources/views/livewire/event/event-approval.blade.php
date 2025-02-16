<div>
    <title>{{env('APP_NAME')}} - Event Approval Management</title>
    {{--Custom Select--}}
    <link rel="stylesheet" href="/assets/plugins/customselect/css/jquery-customselect.css">
    <div class="py-2">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg"><path
                                stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Event Approval(s)</li>
            </ol>
        </nav>
        <div>
            @if (session()->has('message'))
                <div class="alert {{session('alert-class')}}">
                    {{ session('message') }}
                </div>
            @endif
        </div>

        <h1 class="h4 text-gray-500">Event Request Approval Management</h1>
        <div class="row mb-2">
            <div class="col-11" style="margin:0 auto;">
                <div class="alert alert-warning alert-dismissible fade show m-0 flex-grow-1 d-flex align-items-center border border-warning border-2" role="alert" style="color: #8a6d3b;">
                    <p class="h6 text-gray-500 text-left">Hey there, <b>{{$eventCreatorName}} &#128522; </b><br/>
                        @if($venueRequiresApproval)
                            <span>This is where the venue approval takes place. <b>The venue approver MUST approve your venue here before it can be used.</b></span><br/>
                        @endif
                        @if($facilitatorsSelected)
                            <span>Each facilitator item you selected MUST be approved here by the respective facilitator.</span>
                        @endif
                        <br/><span>Once all approvals have been granted, you MUST confirm/accept this request at the <b>Requester Approval</b> level, all the way down below.</span>
                    </p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <div role="separator" class="col-11 dropdown-divider border-3 border-success" style="margin:0 auto;"></div>
    </div>

    <div class="row">
        <div class="col-11 rounded-1 shadow-lg pt-3 event-details-banner-custom" style="margin:0 auto;">
            <h1 class="h6 text-center event-details-banner-header-text-custom">The Event Details are as Below</h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
            <div class="col-lg-12 p-2" wire:ignore>
                <div class="row">
                    <div class="col-md-4 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Event Name: <span class="text-white">{{$eventDetail->title}}</span></p>
                            <p class="h6 text-warning">Event Purpose: <span class="text-white">{{$eventDetail->purpose}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Starts: <span class="text-white">{{date('jS M Y H:i A',strtotime($eventDetail->start))}}</span></p>
                            <p class="h6 text-warning">Ends: <span class="text-white">{{date('jS M Y H:i A',strtotime($eventDetail->end))}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Total Attendees: <span class="text-white">{{$eventDetail->no_of_attendees}}</span></p>
                            <p class="h6 text-warning">Has VIP?: <span class="text-white">@if($eventDetail->vip_present == 1) Yes @else No @endif</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-3 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Venue Type: <span class="text-white">{{$eventDetail->venue_type_name}}</span></p>
                            <p class="h6 text-warning">Venue: <span class="text-white">{{$eventDetail->venue_name.' ('.$eventDetail->venue_description.')'}}</span></p>
                            @php $eventVenueID = $eventDetail->venue_id; @endphp
                            @php $eventVenueAreaID = $eventDetail->venue_area_id; @endphp
                        @endforeach
                    </div>
                </div>
                <div role="separator" class="dropdown-divider border-1 border-gray-400"></div>
                <div class="row">
                    <div class="col-md-4 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Requested By: <span class="text-white">{{$eventDetail->created_by}}</span></p>
                            <p class="h6 text-warning">Event Department: <span class="text-white">{{$eventDetail->dept_name}} - {{$eventDetail->dept_abbr}}</span></p>
                            @php $eventDepartmentName = $eventDetail->dept_name.' - '.$eventDetail->dept_abbr; @endphp
                            @php $eventRequesterID = $eventDetail->event_requester; @endphp
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Category: <span class="text-white">{{$eventDetail->event_category_name}}</span></p>
                            <p class="h6 text-warning">Subcategory: <span class="text-white">{{$eventDetail->event_sub_category_name}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Event Type: <span class="text-white">{{$eventDetail->event_type_name}}</span></p>
                            <p class="h6 text-warning">Venue Area: <span class="text-white">{{$eventDetail->venue_area_name}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-3 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Deleted?: <span class="text-white font-weight-bolder">@if($eventDetail->active == 1) No @else Yes @endif</span></p>
                            <p class="h6 text-warning">Date Created: <span class="text-white">{{date('jS M Y H:i A',strtotime($eventDetail->created_at))}}</span></p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-11 rounded-1 shadow-lg pt-3" style="margin:0 auto;">
            <h1 class="h6 text-center">Event Venue & Facilitation Details</h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
            <div class="col-lg-12 p-2" wire:ignore>
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="text-center text-info">Facilitation Items Details</h5>
                    </div>
                    <table id="facilitator_items" class="table table-centered table-nowrap mb-0 rounded table-bordered table-hover">
                        <thead>
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0">Facilitator Name</th>
                            <th class="border-0">Item Name</th>
                            <th class="border-0">Units</th>
                            <th class="border-0">Charges (KSh)</th>
                            {{--                                <th class="border-0">Sharable</th>--}}
                            <th class="border-0">Total (KSh)</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $count = 0;
                            $charges = 0;
                        @endphp
                        @foreach($eventFacilitationDetails as $eventFacilitationDetail)
                            @if(isset($eventFacilitationDetail->charges))
                                @php
                                    $charges += ($eventFacilitationDetail->charges * $eventFacilitationDetail->units);
                                @endphp
                                <tr>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{++$count}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6 fw-bolder">{{$eventFacilitationDetail->name}}</span></div>
                                        </a>
                                    </td>

                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6 fw-bolder">{{$eventFacilitationDetail->item_name}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6 fw-bolder">{{$eventFacilitationDetail->units}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6 fw-bolder">{{$eventFacilitationDetail->charges}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div>
                                                <span class="h6 fw-bolder text-secondary">
                                                    {{number_format(($eventFacilitationDetail->charges * $eventFacilitationDetail->units), 2)}}
                                                </span>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div role="separator" class="dropdown-divider border-2 border-info col-md-12"></div>
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="text-center text-info">Venue Details & Charges</h5>
                    </div>
                    <table class="table table-centered table-nowrap mb-0 rounded table-bordered table-responsive table-hover">
                        <thead>
                        <th class="border-0">Event Category</th>
                        <th class="border-0">Item Name (Venue)</th>
                        <th class="border-0">Event Type</th>
                        </thead>
                        <tbody>
                        @foreach($eventDetails as $eventDetail)
                            <tr>
                                <td>
                                    {{$eventDetail->event_category_name}}
                                </td>
                                <td>
                                    {{$eventDetail->venue_name}}
                                </td>
                                <td>
                                    {{$eventDetail->event_type_name}}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="shadow bg-gray-300">
                            <td colspan="2">
                                <span class="h6">
                                    <strong>Venue Charges</strong>
                                </span>
                            </td>
                            <td>
                                <span class="h6 text-secondary">
                                    <strong>{{number_format($eventCharges, 2)}}</strong>
                                </span>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div role="separator" class="dropdown-divider border-2 border-info col-md-12"></div>
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="text-center text-info">Sharable Items</h5>
                    </div>
                    <table class="table table-centered table-nowrap mb-0 rounded table-bordered table-hover">
                        <thead>
                        <tr>
                            <th class="border-0">Event Name</th>
                            <th class="border-0">Starts</th>
                            <th class="border-0">Ends</th>
                            <th class="border-0">Item</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($sharableEvents as $sharableEvent)
                            @if(isset($sharableEvent->title))
                                <tr>
                                    <td>{{$sharableEvent->title}}</td>
                                    <td>{{$sharableEvent->start}}</td>
                                    <td>{{$sharableEvent->end}}</td>
                                    <td>{{$sharableEvent->name}}</td>
                                </tr>
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div role="separator" class="dropdown-divider border-2 border-info col-md-12"></div>
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="text-center text-danger">Total Event Cost</h5>
                    </div>
                    <div class="col-md-12 bg-info rounded text-center">
                        <h4 class="text-gray-300 font-weight-bolder">The Total Cost of the Event is: <span class="text-white font-weight-bolder">{{number_format(($eventCharges + $charges), 2)}}</span> Ksh</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div role="separator" class="col-11 dropdown-divider border-3 mt-4 border-secondary" style="margin:0 auto;"></div>

    <div class="row mt-4">
        <div class="col-11 rounded-1 shadow-lg pt-3" style="margin:0 auto;">
            <h1 class="h5 text-center text-secondary">Approvals Section</h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-400"></div>
            <div class="col-lg-12 p-3" wire:ignore>

                <!-- This list was fetched by ordering by the approval level's 'position' in 'ASC' order -->
                @foreach($approvalLevels as $approvalLevel)
                    <!-- BEGIN redesign the approval process flow ------------------------------------------------ -->

                    <!-- Check if user can approve this venue -->
                    @php $canUserApproveThisVenue = 0; @endphp
                    @if($approvalLevel->is_admin_approver == 1)
                        @php $canUserApproveThisVenue = \App\Http\Livewire\Event\EventApproval::checkIfUserCanApproveThisVenue($this->eventUlid); @endphp
                    @endif

                    <!-- Check if the current level is the one that should action the request -->
                    @php $isLevelNextInLineInTheWorkflow = \App\Http\Livewire\Event\EventApproval::checkIfApprovalWorkflowLevelIsNextInLine($this->eventUlid, $this->eventDepartment, $approvalLevel->id); @endphp

                    <div class="row mb-4 shadow-lg border-1 border-warning p-4">
                        <div class="col-md-12">
                            <h6 class="text-center text-info">{{$approvalLevel->level}}</h6>
                        </div>
                        <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>

                        <!-- Get the department approvers at this level -->
                        @php $departmentApproversAtAGivenLevel = \App\Http\Livewire\Event\EventApproval::getDepartmentApproversAtAGivenLevel($approvalLevel->id, $this->eventDepartment); @endphp

                            {{--@if($approvalLevel->is_facilitator_approver == 1)
                                @php $facilitatorApprovers = \App\Http\Livewire\Event\EventApproval::getFacilitatorApprovers($this->eventId); @endphp

                                @if($facilitatorApprovers)
                                    <ol>
                                    @foreach($facilitatorApprovers as $facilitatorApprover)
                                        <li>{{$facilitatorApprover->last_name}} => {{$facilitatorApprover->facilitator_name}}</li>
                                    @endforeach
                                    </ol>
                                @endif
                           @endif--}}

                        <!-- If this department has not been assigned approvers at this level -->
                        @if(!$departmentApproversAtAGivenLevel)
                            <div class="col-md-12 p-2 border border-1 border-gray-300">
                                <p class="h6 text-center text-gray-500"><i class="fa fa-comment" aria-hidden="true"></i> System Response</p>
                                <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                <div class="text-center">

                                    @if($approvalLevel->is_facilitator_approver == 1 || $approvalLevel->is_requester_confirmation == 1)
                                        @php $facilitatorApprovers = \App\Http\Livewire\Event\EventApproval::getFacilitatorApprovers($this->eventId); @endphp
                                        <div class="alert alert-info alert-dismissible fade show mt-2" role="alert">
                                            @if($approvalLevel->is_facilitator_approver == 1)
                                                @if($facilitatorApprovers)
                                                    <h6 class="text-gray-500 text-center">
                                                        <strong>
                                                            <span class="text-gray-600">Waiting for facilitators to approve...</span>
                                                        </strong>
                                                    </h6>
                                                @else
                                                    <h6 class="text-gray-500 text-center">
                                                        <strong>
                                                            <span class="text-danger">No Facilitator approvers found!</span>
                                                        </strong>
                                                    </h6>
                                                    <a class="text-white small btn btn-warning btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                                @endif
                                            @endif
                                            @if($approvalLevel->is_requester_confirmation == 1)
                                                <!-- If the approval level is not the currently active one, inform the user that it is in the 'WAITING' list -->
                                                <h6 class="text-gray-500 text-center">
                                                    <strong>
                                                        In Queue
                                                    </strong>
                                                    <br><small class="text-gray-400">This level will be active if the immediate previous level approves</small>
                                                </h6>
                                            @endif
                                        </div>
                                    @else
                                        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                                            <h6 class="text-gray-500 text-center">
                                                <strong>
                                                    The <span class="text-secondary">{{$eventDepartmentName}}</span> department has no event approver(s) at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                                </strong>
                                            </h6>
                                            <a class="text-white small btn btn-info btn-xs" target="_blank" href="{{route('eventApprover')}}"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Double check that there are approvers at this level, sometimes it can be empty, e.g. when a user account is inactive -->
                            @if($departmentApproversAtAGivenLevel->count() > 0)
                                <!-- Check if for this event request, and at this level, there exists a record in the workflow -->
                                @php $approvalWorkflowStatuses = \App\Http\Livewire\Event\EventApproval::getApprovalWorkflowForThisLevel($this->eventUlid, $approvalLevel->id); @endphp
                                <!-- If this approval level for this event was not found in the workflow - display the approval actions -->
                                @if(!$approvalWorkflowStatuses)
                                    <!-- Check if the current level is the one that should action the request -->
                                    {{--@php $isLevelNextInLineInTheWorkflow = \App\Http\Livewire\Event\EventApproval::checkIfApprovalWorkflowLevelIsNextInLine($this->eventUlid, $this->eventDepartment, $approvalLevel->id); @endphp--}}
                                    <div class="col-md-6 p-2 border border-1 border-gray-300">
                                        <p class="h6 text-center text-secondary">Actions</p>
                                        <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                        <div class="text-center">

                                            @php $canActionOwnEvent = 0; $showNoActionFeedback = 0; @endphp
                                            @foreach($departmentApproversAtAGivenLevel as $approverAtThisLevel)
                                                <!-- Check if the approver at this level is also the person who created the event request AND whether there is permission to approve own event requests -->
                                                @if((auth()->user()->id == $approverAtThisLevel->user_id && $approverAtThisLevel->user_id == $eventRequesterID) && $approverAtThisLevel->can_approve_own_requests == 1)
                                                    @php $canActionOwnEvent = 1; @endphp
                                                    <!-- If you didn't create this event request, but you are an approver at this level, you should be allowed to approve -->
                                                @elseif(auth()->user()->id == $approverAtThisLevel->user_id && $approverAtThisLevel->user_id != $eventRequesterID)
                                                    @php $canActionOwnEvent = 1; @endphp
                                                @endif
                                            @endforeach

                                            <!-- Begin check if approval level is next ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->
                                            @if($isLevelNextInLineInTheWorkflow)
                                                <!-- If the user is allowed to action this request, or if the user is the creator of this request-->
                                                @if($canActionOwnEvent == 1 || ($approvalLevel->is_requester_confirmation == 1 && auth()->user()->id == $eventRequesterID) || ($approvalLevel->is_admin_approver == 1 && $canUserApproveThisVenue) || Auth::user()->hasRole('Admin'))
                                                    <!-- Begin don't show the action buttons for facilitator approvers -->
                                                    <!-- This is because facilitators have to approve/reject each individual item -->
                                                    @if($approvalLevel->is_facilitator_approver != 1)
                                                        @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                                            <!-- If this is the approval level status for this approval level -->
                                                            <!-- For the record, there are Approval Level Statuses for each Approval Level -->
                                                            @if($approvalLevelStatus['approval_level_id'] == $approvalLevel->id)
                                                                @foreach($approvalLevelStatus['approval_levels'] as $approval_level_status)
                                                                    <!-- The approval level status with the 'is_green_light' as TRUE is used to APPROVE -->
                                                                    @if($approval_level_status['is_green_light'] == 1)
                                                                        <button class="btn btn-success shadow-lg text-white font-weight-bolder" wire:click="addToApprovalWorkflow('{{$eventUlid}}', {{$approvalLevel->id}}, {{$approval_level_status['id'] }}, {{$approval_level_status['is_green_light'] }}, {{$approvalLevel->is_requester_confirmation}})">
                                                                            <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                            {{$approval_level_status['status']}}
                                                                        </button>
                                                                    <!-- The approval level status with the 'implies_rejection' as TRUE is used to DECLINE -->
                                                                    @elseif($approval_level_status['implies_rejection'] == 1)
                                                                        <button class="btn btn-danger shadow-lg text-white font-weight-bolder" wire:click="addToApprovalWorkflow('{{$eventUlid}}', {{$approvalLevel->id}}, {{$approval_level_status['id'] }}, {{$approval_level_status['is_green_light'] }}, {{$approvalLevel->is_requester_confirmation}})">
                                                                            <i class="fa fa-thumbs-down" aria-hidden="true"></i>
                                                                            {{$approval_level_status['status']}}
                                                                        </button>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                    <!-- End don't show the action buttons for facilitator approvers -->
                                                @else
                                                    <!-- Sometimes a user can be an approver at this level, but they are not allowed to approve requests that they created -->
                                                    <!-- I.e. 'can_approve_own_requests' is FALSE, hence, inform them that they are not allowed to action the request -->
                                                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                You are NOT ALLOWED to action this event request at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                                            </strong>
                                                            <br><small class="text-gray-400">This is because you created this event request</small>
                                                        </h6>
                                                        <a class="text-white small btn btn-info btn-xs" target="_blank" href="{{route('eventApprover')}}"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                                    </div>
                                                @endif
                                            @else
                                                <!-- If the approval level is not the currently active one, inform the user that it is in the 'WAITING' list -->
                                                <div class="alert alert-info alert-dismissible fade show mt-2" role="alert">
                                                    <h6 class="text-gray-500 text-center">
                                                        <strong>
                                                            In Queue
                                                        </strong>
                                                        <br><small class="text-gray-400">This level will be active if the immediate previous level approves</small>
                                                    </h6>
                                                </div>
                                            @endif
                                            <!-- End check if approval level is next ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ -->

                                            <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                            @if($approvalLevel->is_facilitator_approver != 1 && $approvalLevel->is_requester_confirmation != 1)
                                                <div class="">
                                                    <p class="mt-3 mb-2 text-tertiary">Approvers:</p>
                                                    <div role="separator" class="dropdown-divider border-1 border-gray-200"></div>
                                                    <ul style="list-style-type: none;">
                                                        @if($approvalLevel->is_admin_approver == 1)
                                                            @php
                                                                $allVenueApprovers = \App\Http\Livewire\Event\EventApproval::getAllVenueApprovers($eventUlid);
                                                            @endphp
                                                            @if(!$allVenueApprovers)
                                                                <span class="text-danger h5">No Approvers have been assigned.</span></p>
                                                            @else
                                                                @foreach($allVenueApprovers as $allVenueApprover)
                                                                    <li>{{$allVenueApprover->last_name.', '.$allVenueApprover->other_names}}</li>
                                                                @endforeach
                                                            @endif
                                                        @else
                                                            <!-- Display all approvers at this level for this department -->
                                                            @foreach($departmentApproversAtAGivenLevel as $approverAtThisLevel)
                                                                @php $eventRequester = ''; @endphp
                                                                @if($approverAtThisLevel->user_id == $eventRequesterID)
                                                                    @php $eventRequester = '=> Requester'; @endphp
                                                                @endif

                                                                @if(auth()->user()->id == $approverAtThisLevel->user_id)
                                                                    <li>{{$approverAtThisLevel->last_name.', '.$approverAtThisLevel->other_names}}<span class="text-info"> (You) {{$eventRequester}}</span></li>
                                                                @else
                                                                    <li>{{$approverAtThisLevel->last_name.', '.$approverAtThisLevel->other_names}} <span class="text-info">{{$eventRequester}}</span></li>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            @else
                                                <div class="alert alert-info alert-dismissible fade show mt-2" role="alert">
                                                    <h6 class="text-gray-500 text-center">
                                                        <strong>
                                                            @if($approvalLevel->is_facilitator_approver == 1)
                                                                <span class="text-gray-600">Waiting for facilitators to approve...</span>
                                                            @endif
                                                            @if($approvalLevel->is_requester_confirmation == 1)
                                                                <span class="text-gray-600">Waiting for requester confirmation...</span>
                                                            @endif
                                                        </strong>
                                                    </h6>
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                    <!-- This section was commented out using - style="display: none;" on 2024-09-22 -->
                                    <!-- Its implementation is incomplete due to the uncertainty of its requirement as of the date above -->
                                    <div class="col-md-5 p-2 border border-1 border-gray-300" style="display: none;">
                                        <p class="h6 text-center text-gray-600">Upload Attachments</p>
                                        <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                        <div class="text-center">
                                            <div class="col-lg-12 p-2">
                                                <!-- If this approval level is not the currently active one, don't allow mouse pointer (click) actions -->
                                                <div class="row" @if(!$isLevelNextInLineInTheWorkflow) style="pointer-events: none;" @endif>
                                                    <!-- The condition above also applies if a user is not allowed to approve this request -->
                                                    <div class="col-md-12 m-1 p-1" @if($canActionOwnEvent != 1) style="pointer-events: none;" @endif>
                                                        <form {{--wire:submit.prevent="save"--}}>
                                                            <div class="mb-3">
                                                                <input type="file" class="form-control" {{--wire:model="attachment"--}}>
                                                            </div>

                                                            @error('file') <span class="error">{{ $message }}</span> @enderror
                                                            <div class="mb-3">
                                                                <button type="submit" class="form-control btn-sm btn-gray-300" disabled="disabled">
                                                                    @if($canActionOwnEvent != 1)
                                                                        <span class="text-danger">
                                                                            <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                                                                            Not Allowed!
                                                                        </span>
                                                                    @else
                                                                        <span class="text-dark">
                                                                            <i class="fa fa-upload" aria-hidden="true"></i>
                                                                            Upload
                                                                        </span>
                                                                    @endif
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- If this approval level for this event EXISTS IN THE WORKFLOW - display the approval actions taken -->
                                    <div class="col-md-12 p-2 border border-1 border-gray-300">
                                        <p class="h6 text-center text-gray-500"><i class="fa fa-comment" aria-hidden="true"></i> System Response</p>
                                        <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                        <div class="text-center">
                                            <!-- Double check if an entry was found in the workflow-->
                                            @if($approvalWorkflowStatuses->count() > 0)
                                                <!-- For the approval Workflow Statuses use the div background color 'reflective' of the action taken -->
                                                <!--
                                                    implies_skip_level => Means your request SKIPPED this level of approval
                                                    implies_revise_action => Means EDIT or UPDATE your request and submit again
                                                    implies_rejection => Means your request was DECLINED at this level
                                                    is_green_light => Means that your request was APPROVED at this level
                                                -->
                                                @foreach($approvalWorkflowStatuses as $approvalWorkflowStatus)
                                                    <div class="alert
                                                        @if($approvalWorkflowStatus->implies_skip_level == 1)
                                                            alert-warning
                                                        @elseif($approvalWorkflowStatus->implies_revise_action == 1)
                                                            alert-info
                                                        @elseif($approvalWorkflowStatus->implies_rejection == 1)
                                                            alert-secondary
                                                        @else
                                                            alert-success
                                                        @endif alert-dismissible fade show mt-2" role="alert">
                                                        <!-- Display who (the approver) actioned this request -->
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                This request has been actioned by <span class="text-success">{{$approvalWorkflowStatus->last_name.', '.$approvalWorkflowStatus->other_names}}</span> on <span class="text-secondary">{{date('jS M Y H:i A',strtotime($approvalWorkflowStatus->updated_at))}}</span>
                                                            </strong>
                                                        </h6>
                                                        <!-- Display the action taken by the approver -->
                                                        <!--
                                                            implies_skip_level => Means your request SKIPPED this level of approval
                                                            implies_revise_action => Means EDIT or UPDATE your request and submit again
                                                            implies_rejection => Means your request was DECLINED at this level
                                                            is_green_light => Means that your request was APPROVED at this level
                                                        -->
                                                        <h4 class="text-gray-500 text-center">
                                                            @if($approvalWorkflowStatus->is_green_light == 1)
                                                                Action Taken:
                                                                <span class="text-success">
                                                                    <strong>
                                                                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                        {{$approvalWorkflowStatus->status}}
                                                                    </strong>
                                                                </span>
                                                            @elseif($approvalWorkflowStatus->implies_skip_level == 1)
                                                                Action Taken:
                                                                <span class="text-gray-600">
                                                                    <strong>
                                                                        <i class="fa fa-fast-forward" aria-hidden="true"></i>
                                                                        {{$approvalWorkflowStatus->status}}
                                                                    </strong>
                                                                </span>
                                                            @elseif($approvalWorkflowStatus->implies_revise_action == 1)
                                                                Action Taken:
                                                                <span class="text-info">
                                                                    <strong>
                                                                        <i class="fa fa-pause" aria-hidden="true"></i>
                                                                        {{$approvalWorkflowStatus->status}}
                                                                    </strong>
                                                                </span>
                                                            @else
                                                                Action Taken:
                                                                <span class="text-danger">
                                                                    <strong>
                                                                        <i class="fa fa-thumbs-down" aria-hidden="true"></i>
                                                                        {{$approvalWorkflowStatus->status}}
                                                                    </strong>
                                                                </span>
                                                            @endif
                                                        </h4>
                                                    </div>
                                                    <div>
                                                        <!-- Inform the user when the action taken means 'EDIT or UPDATE your request and submit again' -->
                                                        @if($approvalWorkflowStatus->implies_revise_action == 1)
                                                            <p class="h5 text-info">
                                                                For this event request to move to the next level in the approval chain, all items MUST BE ACCEPTED
                                                            </p>
                                                            <p class="h5 text-info">
                                                                Therefore, you are required to REVISE or
                                                                <a href="{{url('manage-event').'/'.$this->eventUlid}}" class="btn btn-xs btn-secondary" target="_blank">
                                                                    <span class="h6 text-white p-2">
                                                                        <i class="fas fa-edit"></i> EDIT
                                                                    </span>
                                                                </a>
                                                                this event request
                                                            </p>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <!-- If no entry was found in the workflow, inform the user -->
                                                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                                                    <h6 class="text-secondary text-center">
                                                        <strong>
                                                            Problem fetching the event request approver
                                                        </strong>
                                                    </h6>
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                               @endif
                            @else
                                <!-- If no approvers for this department at this level were found, inform the user -->
                                <div class="col-md-12 p-2 border border-1 border-gray-300">
                                    <p class="h6 text-center text-gray-500"><i class="fa fa-comment" aria-hidden="true"></i> System Response</p>
                                    <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                    <div class="text-center">
                                        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                                            <h6 class="text-gray-500 text-center">
                                                <strong>
                                                    Could not fetch department approver(s) for <span class="text-secondary">{{$eventDepartmentName}}</span> at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                                </strong>
                                                <br><small class="text-gray-400">This is likely because of deactivated user account(s)</small>
                                            </h6>
                                            <a class="text-white small btn btn-info btn-xs" target="_blank" href="{{route('eventApprover')}}"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                    <!-- If the current approval level is the 'Facilitator Approver Level', display all the (active) Facilitator Items selected for this event -->
                    @if($approvalLevel->is_facilitator_approver == 1)
                        <div class="row mb-4 border border-3 border-red-100 p-4">
                            <div class="col-md-12">
                                <h6 class="text-center text-gray-600">Facilitator Items Management</h6>
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                            <!-- If this level is no longer the currently active level (meaning that the facilitators have already taken action on their requested items), disable the pointer/click option -->
                            <table id="facilitator_items" @if($isLevelNextInLineInTheWorkflow != 1) style="pointer-events: none;" @endif class="table table-centered table-nowrap mb-0 rounded table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th class="border-0 rounded-start">#</th>
                                    <th class="border-0">Facilitator Name</th>
                                    <th class="border-0">Item Name</th>
                                    <th class="border-0">Units</th>
                                    <th class="border-0">Charges (KSh)</th>
                                    <th class="border-0">Total (KSh)</th>
                                    <th class="border-0">Status</th>
                                    <th class="border border-1 border-gray-300">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @php
                                    $count = 0;
                                    $charges = 0; // Can be removed
                                @endphp
                                <!-- Below are only the event items that the currently logged in user can approve -->
                                @foreach($facilitatorItemsUserCanApprove as $facilitatorItemUserCanApprove)
                                    <!-- If the items have their charges set -->
                                    @if(isset($facilitatorItemUserCanApprove->charges))
                                        @php
                                            $charges += ($facilitatorItemUserCanApprove->charges * $facilitatorItemUserCanApprove->units); // Can be removed
                                            // Check if this specific item has been acted upon (accepted/rejected)
                                            $eventItemActionStatus = \App\Http\Livewire\Event\EventApproval::checkEventItemActionStatus($eventUlid, $facilitatorItemUserCanApprove->item_id);
                                            // Get all facilitator approvers
                                            $allFacilitatorApprovers = \App\Http\Livewire\Event\EventApproval::getAllFacilitatorApprovers($facilitatorItemUserCanApprove->facilitator_id);
                                        @endphp
                                        <tr>
                                            <td class="border-0">
                                                <div><span class="h6">{{++$count}}</span></div>
                                            </td>
                                            <td class="border-0">
                                                <div>
                                                    <p><span class="h6 fw-bolder">{{$facilitatorItemUserCanApprove->name}}</span><br/>
                                                    <small class="text-info">{{$facilitatorItemUserCanApprove->description}}</small><br/>
                                                    <small class="text-gray-500">Approvers:</small></p>
                                                    <div class="bg-gray-200 border border-3 border-gray-300 text-gray-500 rounded" style="width:60%; height:65px; overflow-y: scroll;font-size: .5rem!important;">
                                                        <p class="p-1">
                                                        @if($allFacilitatorApprovers)
                                                            @foreach($allFacilitatorApprovers as $allFacilitatorApprover)
                                                                <small class="text-gray-500">
                                                                    {{$allFacilitatorApprover->last_name.', '.$allFacilitatorApprover->other_names}}
                                                                </small><br/>
                                                            @endforeach
                                                        @endif
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="border-0">
                                                <div>
                                                    <p class="h6 fw-bolder">{{$facilitatorItemUserCanApprove->item_name}}</p>
                                                    @if($facilitatorItemUserCanApprove->is_sharable)
                                                        <small class="text-success">Sharable</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="border-0">
                                                <div><span class="h6 fw-bolder">{{$facilitatorItemUserCanApprove->units}}</span></div>
                                            </td>
                                            <td class="border-0">
                                                <div><span class="h6 fw-bolder">{{$facilitatorItemUserCanApprove->charges}}</span></div>
                                            </td>
                                            <td class="border-0">
                                                <a href="#" class="d-flex align-items-center">
                                                    <div>
                                                    <span class="h6 fw-bolder text-secondary">
                                                        {{number_format(($facilitatorItemUserCanApprove->charges * $facilitatorItemUserCanApprove->units), 2)}}
                                                    </span>
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="border-0">
                                                <div class="d-flex align-items-center">
                                                    <!-- If an item has not been acted upon, mark it as 'Pending' -->
                                                    @if($eventItemActionStatus == 2)
                                                        <span class="h6 text-gray-400">Pending</span>
                                                    @else
                                                        <!-- Otherwise, display the action taken, and who took it -->
                                                        @if($facilitatorItemUserCanApprove->accepted == 1)
                                                            <p class="h6 text-success">Accepted
                                                                <span class="small text-gray-600">&nbsp; By {{$eventItemActionStatus[0]['username']}}</span>
                                                            </p>
                                                        @else
                                                            <p class="h6 text-danger">Rejected
                                                                <span class="small text-gray-600">&nbsp; By {{$eventItemActionStatus[0]['username']}}</span>
                                                            </p>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="border border-1 border-gray-300">
                                                <!-- Display the action options that the designated item approver can take -->
                                                <div class="form-check">
                                                    <!-- The parameter '1' is used to indicate 'approval' -->
                                                    <input class="form-check-input border border-3 border-success rounded-circle" {{--wire:model="facilitator_item_action" --}}type="checkbox" name="facilitator_item_action" id="facilitator_item_action" value="1"
                                                           wire:click="handleEventItemAction({{$this->eventId}}, '{{$eventUlid}}', {{$facilitatorItemUserCanApprove->item_id}}, {{$approvalLevel->id}}, 1)" @if(is_array($eventItemActionStatus)) @if($eventItemActionStatus[0]['action'] == 1) checked @endif @endif>
                                                    <label class="form-check-label text-success" for="facilitator_item_action">
                                                        Accept
                                                        {{--<button class="btn-success btn-xs">Accept</button>--}}
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <!-- The parameter '0' is used to indicate 'rejection' -->
                                                    <input class="form-check-input border border-3 border-danger rounded-circle" {{--wire:model="facilitator_item_action" --}}type="checkbox" name="facilitator_item_action" id="facilitator_item_action" value="0"
                                                           wire:click="handleEventItemAction({{$this->eventId}}, '{{$eventUlid}}', {{$facilitatorItemUserCanApprove->item_id}}, {{$approvalLevel->id}}, 0)" @if(is_array($eventItemActionStatus)) @if($eventItemActionStatus[0]['action'] == 0) checked @endif @endif>
                                                    <label class="form-check-label text-danger" for="facilitator_item_action">
                                                        Reject
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    {{-- Check if this event requires a locally managed venue --}}
                    @if($approvalLevel->is_admin_approver == 1)
                        @php
                            $locallyManagedVenues = \App\Http\Livewire\Event\EventApproval::getLocallyManagedVenues($eventVenueID, $eventVenueAreaID);
                        @endphp

                        @if($locallyManagedVenues && $canUserApproveThisVenue)
                            <div class="row mb-4 border border-3 border-gray-300 p-4" @if($isLevelNextInLineInTheWorkflow != 1) style="pointer-events: none;" @endif>
                                <div class="col-md-12">
                                    <h6 class="text-center text-gray-600">Admin Venue Management</h6>
                                </div>
                                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                <div class="row">
                                    <div class="col-md-12 mb-1">
                                        <div class="row">
                                            <div class="col-md-6 mb-1">
                                                <label for="locally_managed_venues">Select the Venue to Allocate</label>
                                                <select class="form-control mt-1 custom-select" id="locally_managed_venues">
                                                    <option selected value="">Select...</option>
                                                    @foreach($locallyManagedVenues as $locallyManagedVenue)
                                                        <option data-location="{{$locallyManagedVenue->id}}" value="{{$locallyManagedVenue->id}}">
                                                            {{$locallyManagedVenue->name.' - '.$locallyManagedVenue->description.' | Cap: '.$locallyManagedVenue->capacity}}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2 mb-1">
                                                <label for="allocate_locally_managed_venues">Click to Allocate</label>
                                                <button class="btn btn-mb btn-info text-white form-control mt-1" id="allocate_locally_managed_venues">
                                                    <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                    Submit
                                                </button>
                                            </div>
                                        </div>
                                        {{--<small class="small text-info">Feedback here</small>--}}
                                    </div>
                                </div>
                            </div>
                       @endif
                    @endif

                    @if($approvalLevel->is_requester_confirmation == 1)
                        <div class="row mb-4 border border-3 border-gray-300 p-4">
                            <div class="col-md-12">
                                <h6 class="text-center text-gray-600">Requester Confirmation</h6>
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                        </div>
                    @endif

                    <div role="separator" class="dropdown-divider border border-3 border-warning"></div>
                    <!-- END redesign the approval process flow ------------------------------------------------ -->
                @endforeach

                <div class="row mb-4 shadow-lg border border-2 border-success p-4">
                    <div class="col-md-12">
                        <h6 class="text-center text-success">Route Log</h6>
                    </div>
                    <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                    <div class="col-md-12 p-2 border border-1 border-gray-300 text-center">
                        <h5 class="text-gray-400">Content here</h5>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>
    <script>
        $(document).ready(function() {
            $("#locally_managed_venues").customselect();
        });
    </script>
    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.on('pageReload', () => {
                window.location.reload();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Add click event listener to the submit button
            $('#allocate_locally_managed_venues').click(function(e) {
                e.preventDefault(); // Prevent the default form submission behavior

                // Get the selected value from the dropdown
                var selectedVenue = $('#locally_managed_venues').val();
                var SITEURL = '{{ url('/') }}';
                var eventUlid = '<?=$eventUlid;?>';

                // Check if a venue is selected
                if (selectedVenue === "") {
                    displayNotification('Please select a venue before submitting.', 0);
                    return;
                }

                // Send the selected venue to the server via AJAX
                $.ajax({
                    url: SITEURL + "/allocate-locally-managed-venue/"+eventUlid,
                    method: 'POST',
                    data: {
                        selectedVenue: selectedVenue,
                        eventUlid: eventUlid,
                        _token: '{{ csrf_token() }}' // CSRF token for security
                    },
                    success: function(response) {
                        if (response.error) {
                            displayNotification(response.message, 0);
                        }else{
                            displayNotification(response.message, 1);
                            setTimeout(function (){
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function(xhr, status, error) {
                        // alert('An error occurred: ' + error);
                        displayNotification('An error occurred: ' + error, 0);
                    }
                });
            });
        });

        function displayNotification(message, status){
            var backgroundColor = '#02b50b';
            if(status == 0){
                backgroundColor = '#ff0505';
            }
            const notyf = new Notyf({
                position: {
                    x: 'right',
                    y: 'top',
                },
                types: [
                    {
                        type: 'danger',
                        background: backgroundColor,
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
                message: message
            });
        }
    </script>

</div>

