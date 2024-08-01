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
                            <p class="h6 text-warning">Venue: <span class="text-white">{{$eventDetail->venue_name}}</span></p>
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

                @foreach($approvalLevels as $approvalLevel)
                    <!-- BEGIN redesign the approval process flow ------------------------------------------------ -->

                    <!-- Check if the current level is the one that should action the request -->
                    @php $isLevelNextInLineInTheWorkflow = \App\Http\Livewire\Event\EventApproval::checkIfApprovalWorkflowLevelIsNextInLine($this->eventUlid, $this->eventDepartment, $approvalLevel->id); @endphp

                    <div class="row mb-4 shadow-lg border-1 border-warning p-4">
                        <div class="col-md-12">
                            <h6 class="text-center text-info">{{$approvalLevel->level}}</h6>
                        </div>
                        <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                        <!-- begin code here -->

                        @php $departmentApproversAtAGivenLevel = \App\Http\Livewire\Event\EventApproval::getDepartmentApproversAtAGivenLevel($approvalLevel->id, $this->eventDepartment); @endphp
                        @if(!$departmentApproversAtAGivenLevel) <!-- If this department has not been assigned approvers at this level -->
                            <div class="col-md-12 p-2 border border-1 border-gray-300">
                                <p class="h6 text-center text-gray-500"><i class="fa fa-comment" aria-hidden="true"></i> System Response</p>
                                <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                <div class="text-center">
                                    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                                        <h6 class="text-gray-500 text-center">
                                            <strong>
                                                The <span class="text-secondary">{{$eventDepartmentName}}</span> department has no event approver(s) at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                            </strong>
                                        </h6>
                                        <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                    </div>
                                </div>
                            </div>
                        @else

                            @if($departmentApproversAtAGivenLevel->count() > 0) <!-- Double check that there are approvers at this level, sometimes it can be empty when a user account is inactive -->
                                @php $approvalWorkflowStatuses = \App\Http\Livewire\Event\EventApproval::getApprovalWorkflowForThisLevel($this->eventUlid, $approvalLevel->id); @endphp
                                @if(!$approvalWorkflowStatuses) <!-- If this approval level for this event was not found in the workflow -->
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
                                                <!-- Show 'No Actions' for someone who is not an approver - or just don't let them access this view ;-) -->
                                                {{--@if(auth()->user()->id != $approverAtThisLevel->user_id)
                                                    @php $showNoActionFeedback = 1; @endphp
                                                @endif--}}
                                            @endforeach

                                            <!-- Begin check if approval level is next -->
                                            @if($isLevelNextInLineInTheWorkflow)
                                                @if($canActionOwnEvent == 1)
                                                    @if($approvalLevel->is_facilitator_approver != 1) <!-- Begin don't show the buttons for facilitator approvers -->
                                                        @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                                            @if($approvalLevelStatus['approval_level_id'] == $approvalLevel->id)
                                                                @foreach($approvalLevelStatus['approval_levels'] as $approval_level_status)
                                                                    @if($approval_level_status['is_green_light'] == 1)
                                                                        <button class="btn btn-success shadow-lg text-white font-weight-bolder" wire:click="addToApprovalWorkflow('{{$eventUlid}}', {{$approvalLevel->id}}, {{$approval_level_status['id'] }}, {{$approval_level_status['is_green_light'] }}, {{$approvalLevel->is_requester_confirmation}})">
                                                                            <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                            {{$approval_level_status['status']}}
                                                                        </button>
                                                                    @elseif($approval_level_status['is_green_light'] == 0 && $approval_level_status['implies_skip_level'] == 0)
                                                                        <button class="btn btn-danger shadow-lg text-white font-weight-bolder" wire:click="addToApprovalWorkflow('{{$eventUlid}}', {{$approvalLevel->id}}, {{$approval_level_status['id'] }}, {{$approval_level_status['is_green_light'] }}, {{$approvalLevel->is_requester_confirmation}})">
                                                                            <i class="fa fa-thumbs-down" aria-hidden="true"></i>
                                                                            {{$approval_level_status['status']}}
                                                                        </button>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        @endforeach
                                                    @endif <!-- End don't show the buttons for facilitator approvers -->
                                                @else
                                                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                You are NOT ALLOWED to action this event request at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                                            </strong>
                                                            <br><small class="text-gray-400">This is because you created this event request</small>
                                                        </h6>
                                                        <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="alert alert-info alert-dismissible fade show mt-2" role="alert">
                                                    <h6 class="text-gray-500 text-center">
                                                        <strong>
                                                            In Queue
                                                        </strong>
                                                        <br><small class="text-gray-400">This level will be active if the immediate previous level approves</small>
                                                    </h6>
                                                </div>
                                            @endif

                                            <!-- End check if approval level is next -->

                                            <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                            <div class="">
                                                <p class="mt-3 mb-2 text-tertiary">Approvers:</p>
                                                <div role="separator" class="dropdown-divider border-1 border-gray-200"></div>
                                                <ul style="list-style-type: none;">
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
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-5 p-2 border border-1 border-gray-300">
                                        <p class="h6 text-center text-gray-600">Upload Attachments</p>
                                        <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                        <div class="text-center">
                                            <div class="col-lg-12 p-2">
                                                <div class="row" @if(!$isLevelNextInLineInTheWorkflow) style="pointer-events: none;" @endif>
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
                                    <div class="col-md-12 p-2 border border-1 border-gray-300">
                                        <p class="h6 text-center text-gray-500"><i class="fa fa-comment" aria-hidden="true"></i> System Response</p>
                                        <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                        <div class="text-center">

                                            @if($approvalWorkflowStatuses->count() > 0)
                                                @foreach($approvalWorkflowStatuses as $approvalWorkflowStatus)
                                                    <div class="alert @if($approvalWorkflowStatus->implies_skip_level == 1) alert-warning @else alert-success @endif alert-dismissible fade show mt-2" role="alert">
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                This request has been actioned by <span class="text-success">{{$approvalWorkflowStatus->last_name.', '.$approvalWorkflowStatus->other_names}}</span> on <span class="text-secondary">{{date('jS M Y H:i A',strtotime($approvalWorkflowStatus->updated_at))}}</span>
                                                            </strong>
                                                        </h6>
                                                        <h4 class="text-gray-500 text-center">
                                                            @if($approvalWorkflowStatus->is_green_light == 1)
                                                                Action Taken:
                                                                <span class="text-success">
                                                                    <strong>
                                                                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                        {{$approvalWorkflowStatus->status}}
                                                                    </strong>
                                                                </span>
                                                            @else
                                                                @if($approvalWorkflowStatus->implies_skip_level == 1)
                                                                    Action Taken:
                                                                    <span class="text-gray-400">
                                                                        <strong>
                                                                            <i class="fa fa-fast-forward" aria-hidden="true"></i>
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
                                                            @endif
                                                        </h4>
                                                    </div>
                                                @endforeach
                                            @else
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
                                            <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        @endif

                        <!-- end code here -->
                    </div>

                    @if($approvalLevel->is_facilitator_approver == 1)
                        <div class="row mb-4 border border-3 border-red-100 p-4">
                            <div class="col-md-12">
                                <h6 class="text-center text-gray-600">Facilitator Items Management</h6>
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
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
                                    $charges = 0;
                                @endphp
                                @foreach($facilitatorItemsUserCanApprove as $facilitatorItemUserCanApprove)
                                    @if(isset($facilitatorItemUserCanApprove->charges))
                                        @php
                                            $charges += ($facilitatorItemUserCanApprove->charges * $facilitatorItemUserCanApprove->units);
                                            $eventItemActionStatus = \App\Http\Livewire\Event\EventApproval::checkEventItemActionStatus($eventUlid, $facilitatorItemUserCanApprove->item_id);
                                        @endphp
                                        <tr>
                                            <td class="border-0">
                                                <div><span class="h6">{{++$count}}</span></div>
                                            </td>
                                            <td class="border-0">
                                                <div><span class="h6 fw-bolder">{{$facilitatorItemUserCanApprove->name}}</span></div>
                                            </td>

                                            <td class="border-0">
                                                <div><span class="h6 fw-bolder">{{$facilitatorItemUserCanApprove->item_name}}</span></div>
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
                                                {{--<div>
                                                    <span class="h6 fw-bolder">{{$eventFacilitationDetail->charges}}</span>
                                                </div>--}}
                                                <div class="d-flex align-items-center">
                                                    @if($eventItemActionStatus == 2)
                                                        <span class="h6 text-gray-400">Pending</span>
                                                    @else
                                                        @if($facilitatorItemUserCanApprove->accepted == 1)
                                                            <span class="h6 text-success">Accepted</span>
                                                            <span class="small text-gray-600">&nbsp; By {{$eventItemActionStatus[0]['username']}}</span>
                                                        @else
                                                            <span class="h6 text-danger">Rejected</span>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="border border-1 border-gray-300">
                                                <div class="form-check">
                                                    <input class="form-check-input border border-3 border-success rounded-circle" {{--wire:model="facilitator_item_action" --}}type="checkbox" name="facilitator_item_action" id="facilitator_item_action" value="1"
                                                           wire:click="handleEventItemAction({{$this->eventId}}, '{{$eventUlid}}', {{$facilitatorItemUserCanApprove->item_id}}, {{$approvalLevel->id}}, 1)" @if(is_array($eventItemActionStatus)) @if($eventItemActionStatus[0]['action'] == 1) checked @endif @endif>
                                                    <label class="form-check-label text-success" for="facilitator_item_action">
                                                        Accept
                                                        {{--<button class="btn-success btn-xs">Accept</button>--}}
                                                    </label>
                                                </div>
                                                <div class="form-check">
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
                        @if($locallyManagedVenues)
                            <div class="row mb-4 border border-3 border-gray-300 p-4" @if($isLevelNextInLineInTheWorkflow != 1) style="pointer-events: none;" @endif>
                                <div class="col-md-12">
                                    <h6 class="text-center text-gray-600">Admin Venue Management</h6>
                                </div>
                                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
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


                   {{-- @php $approvalLevelNeededForThisLevel = 0; @endphp
                    @foreach($approvalLevelsForThisDepartment as $approvalLevelForThisDepartment)
                        @if($approvalLevelForThisDepartment->approval_level_id == $approvalLevel->id)
                            @php $approvalLevelNeededForThisLevel += 1; @endphp
                        @endif
                    @endforeach--}}

                    <!-- Check approval level existence in the workflow table -->
                    {{--<div class="row mb-4 shadow-lg border-1 border-warning p-4">
                        <div class="col-md-12">
                            <h6 class="text-center text-info">{{$approvalLevel->level}}</h6>
                        </div>
                        <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                        <div class="col-md-6 p-2 border border-1 border-gray-300">
                            <p class="h6 text-center text-secondary">Actions</p>
                            <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                            <div class="text-center">

                                @php $departmentApproversAtAGivenLevel = \App\Http\Livewire\Event\EventApproval::getDepartmentApproversAtAGivenLevel($approvalLevel->id, $this->eventDepartment); @endphp
                                @if(!$departmentApproversAtAGivenLevel) <!-- If there are no approvers at this level -->
                                <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                    <h6 class="text-gray-500 text-center">
                                        <strong>
                                            The <span class="text-secondary">{{$eventDepartmentName}}</span> department has not been assigned an event approver at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                        </strong>
                                    </h6>
                                    <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                </div>
                                @else
                                    @if($departmentApproversAtAGivenLevel->count() > 0) <!-- If there are approvers at this level, sometimes it can be empty when a user account is inactive -->

                                        @php $approvalWorkflowStatuses = \App\Http\Livewire\Event\EventApproval::getApprovalWorkflowForThisLevel($this->eventUlid, $approvalLevel->id); @endphp
                                        @if($approvalWorkflowStatuses)
                                            @if($approvalWorkflowStatuses->count() > 0)
                                                @foreach($approvalWorkflowStatuses as $approvalWorkflowStatus)
                                                    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                This request has been actioned by <span class="text-success">{{$approvalWorkflowStatus->last_name.', '.$approvalWorkflowStatus->other_names}}</span> on <span class="text-secondary">{{date('jS M Y H:i A',strtotime($approvalWorkflowStatus->updated_at))}}</span>
                                                            </strong>
                                                        </h6>
                                                        <h4 class="text-gray-500 text-center">
                                                            @if($approvalWorkflowStatus->is_green_light == 1)
                                                                Action Taken:
                                                                <span class="text-success">
                                                                    <strong>
                                                                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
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
                                                @endforeach
                                            @else
                                                <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                                                    <h6 class="text-secondary text-center">
                                                        <strong>
                                                            Problem fetching the approver
                                                        </strong>
                                                    </h6>
                                                </div>
                                            @endif
                                        @else

                                            @php $canActionOwnEvent = 0; $showNoActionFeedback = 0; @endphp
                                            @foreach($departmentApproversAtAGivenLevel as $approverAtThisLevel)
                                                <!-- Check if the approver at this level is also the person who created the event request AND whether there is permission to approve own event requests -->
                                                --}}{{--@if(($approverAtThisLevel->user_id == $eventRequesterID) && $approverAtThisLevel->can_approve_own_requests == 1)--}}{{--
                                                @if((auth()->user()->id == $approverAtThisLevel->user_id && $approverAtThisLevel->user_id == $eventRequesterID) && $approverAtThisLevel->can_approve_own_requests == 1)
                                                    @php $canActionOwnEvent = 1; @endphp
                                                <!-- If you didn't create this event request, but you are an approver at this level, you should be allowed to approve -->
                                                --}}{{--@elseif(($approverAtThisLevel->user_id != $eventRequesterID) && ($approverAtThisLevel->can_approve_own_requests == 1 || $approverAtThisLevel->can_approve_own_requests == 0))--}}{{--
                                                @elseif(auth()->user()->id == $approverAtThisLevel->user_id && $approverAtThisLevel->user_id != $eventRequesterID)
                                                    @php $canActionOwnEvent = 1; @endphp
                                                @endif
                                                <!-- Show 'No Actions' for someone who is not an approver -->
                                                --}}{{--@if(auth()->user()->id != $approverAtThisLevel->user_id)
                                                    @php $showNoActionFeedback = 1; @endphp
                                                @endif--}}{{--
                                            @endforeach


                                            @if($canActionOwnEvent == 1)
                                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                                    @if($approvalLevelStatus['approval_level_id'] == $approvalLevel->id)
                                                        @foreach($approvalLevelStatus['approval_levels'] as $approval_level_status)
                                                            --}}{{--@if($approval_levels->is_green_light == 1)--}}{{--
                                                            @if($approval_level_status['is_green_light'] == 1)
                                                                <button class="btn btn-success shadow-lg text-white font-weight-bolder" wire:click="addToApprovalWorkflow('{{$eventUlid}}', {{$approvalLevel->id}}, {{$approval_level_status['id'] }}, {{$approval_level_status['is_green_light'] }}, {{$approvalLevel->is_requester_confirmation}})">
                                                                    <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                                                                    --}}{{--{{$approval_levels->status}}--}}{{--
                                                                    {{$approval_level_status['status']}}
                                                                </button>
                                                                --}}{{--@elseif($approval_levels->is_green_light == 0)--}}{{--
                                                            @elseif($approval_level_status['is_green_light'] == 0)
                                                                <button class="btn btn-danger shadow-lg text-white font-weight-bolder" wire:click="addToApprovalWorkflow('{{$eventUlid}}', {{$approvalLevel->id}}, {{$approval_level_status['id'] }}, {{$approval_level_status['is_green_light'] }}, {{$approvalLevel->is_requester_confirmation}})">
                                                                    <i class="fa fa-thumbs-down" aria-hidden="true"></i>
                                                                    --}}{{--{{$approval_levels->status}}--}}{{--
                                                                    {{$approval_level_status['status']}}
                                                                </button>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            @else

                                                --}}{{--@if($showNoActionFeedback == 1)
                                                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                No Actions.
                                                            </strong>
                                                        </h6>
                                                        <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                                    </div>
                                                @else
                                                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                                        <h6 class="text-gray-500 text-center">
                                                            <strong>
                                                                You are NOT ALLOWED to action this event request at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                                            </strong>
                                                            <br><small class="text-gray-400">This is because you created this event request</small>
                                                        </h6>
                                                        <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                                    </div>
                                                @endif--}}{{--

                                                <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                                    <h6 class="text-gray-500 text-center">
                                                        <strong>
                                                            You are NOT ALLOWED to action this event request at the <span class="text-secondary">{{$approvalLevel->level}}</span> level.
                                                        </strong>
                                                        <br><small class="text-gray-400">This is because you created this event request</small>
                                                    </h6>
                                                    <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                                </div>

                                            @endif
                                            --}}{{--{{$approvalLevelNeededForThisLevel}}--}}{{--

                                    @endif

                                    <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                                    <div class="">
                                        <p class="mt-3 mb-2 text-tertiary">Approvers:</p>
                                        <div role="separator" class="dropdown-divider border-1 border-gray-200"></div>
                                        <ul style="list-style-type: none;">
                                            @foreach($departmentApproversAtAGivenLevel as $approverAtThisLevel)
                                                @if(auth()->user()->id == $approverAtThisLevel->user_id)
                                                    <li>{{$approverAtThisLevel->last_name.', '.$approverAtThisLevel->other_names}}<span class="text-info"> (You)</span></li>
                                                @else
                                                    <li>{{$approverAtThisLevel->last_name.', '.$approverAtThisLevel->other_names}}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                    @else

                                        <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                                            <h6 class="text-gray-500 text-center">
                                                <strong>
                                                    No approvers were found at the <span class="text-secondary">{{$approvalLevel->level}}</span> level for <span class="text-secondary">{{$eventDepartmentName}}</span> events requests.
                                                </strong>
                                            </h6>
                                            <a class="text-white small btn btn-info btn-xs" target="_blank" href="#"><i class="fa fa-cog" aria-hidden="true"></i> Change this</a>
                                        </div>

                                    @endif
                                @endif

                            </div>
                        </div>
                        <div class="col-md-5 p-2 border border-1 border-gray-300">
                            <p class="h6 text-center text-gray-600">Upload Attachments</p>
                            <div role="separator" class="dropdown-divider border-1 border-warning"></div>
                            <div class="text-center">
                                <div class="col-lg-12 p-2">
                                    <div class="row">
                                        <div class="col-md-12 m-1 p-1">
                                            <form --}}{{--wire:submit.prevent="save"--}}{{-->
                                                <div class="mb-3">
                                                    <input type="file" class="form-control" --}}{{--wire:model="attachment"--}}{{-->
                                                </div>

                                                @error('file') <span class="error">{{ $message }}</span> @enderror
                                                <div class="mb-3">
                                                    <button type="submit" class="form-control btn-sm btn-gray-300" disabled="disabled">Upload</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($approvalLevel->is_facilitator_approver == 1)
                        <div class="row mb-4 border border-3 border-gray-300 p-4">
                            <div class="col-md-12">
                                <h6 class="text-center text-gray-600">Facilitator Items Management</h6>
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                        </div>
                    @endif

                    @if($approvalLevel->is_requester_confirmation == 1)
                        <div class="row mb-4 border border-3 border-gray-300 p-4">
                            <div class="col-md-12">
                                <h6 class="text-center text-gray-600">Requester Confirmation</h6>
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                        </div>
                    @endif

                    <div role="separator" class="dropdown-divider border border-3 border-warning"></div>--}}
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
    <!-- HoD Approval Section -->

    {{--<div class="card-body">
        <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="hodApproval">
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3 class="text-secondary"><i class="fa fa-check" aria-hidden="true"> Department Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    @if(isset($hodApprovalStatus))
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="shadow-lg">
                                    @if($hodApprovalStatus === 1)
                                        <span class="badge bg-success">Approved</span><br><br>
                                    @elseif($hodApprovalStatus === 0)
                                        <span class="badge bg-danger">Declined</span><br><br>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span><br><br>
                                    @endif

                                    @if((auth()->user()->hasRole('HoD') || auth()->user()->hasRole('Admin')) && ! ($hodApprovalStatus === 1 || $hodApprovalStatus === 0))
                                        <div class="shadow-lg">
                                            @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                                @if($approvalLevelStatus->status == 'Approve')
                                                    <button class="btn btn-success" wire:click="approve('{{$eventUlid}}', {{1}})">{{$approvalLevelStatus->status}}</button>
                                                @elseif($approvalLevelStatus->status == 'Decline')
                                                    <button class="btn btn-danger" wire:click="decline('{{$eventUlid}}', {{1}})">{{$approvalLevelStatus->status}}</button>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12"></div>

    <!-- Protocol Approval Section -->
    <div class="card-body" >
        <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check" aria-hidden="true"> Protocol Office Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    @if(isset($hodApprovalStatus) && $hodApprovalStatus === 1)
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="shadow-lg">
                                    @if($showProtocol === 1)
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($showProtocol === 0)
                                        <span class="badge bg-danger">Declined</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span><br><br>
                                    @endif
                                    @if((auth()->user()->hasRole('HoD') || auth()->user()->hasRole('Admin')) && ! ($showProtocol === 1 || $showProtocol === 0))
                                        @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                            @if($approvalLevelStatus->status == 'Approve')
                                                <button class="btn btn-success" wire:click="approve('{{$eventUlid}}', {{2}})">{{$approvalLevelStatus->status}}</button>
                                            @elseif($approvalLevelStatus->status == 'Decline')
                                                <button class="btn btn-danger" wire:click="decline('{{$eventUlid}}', {{2}})">{{$approvalLevelStatus->status}}</button>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    --}}{{-- HoD Approval --}}{{--
    <div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>

    --}}{{-- HoD Approval --}}{{--
    <div class="card-body">
        <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3 class="text-danger"><i class="fa fa-check" aria-hidden="true"> Finance Office Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    @if(isset($showProtocol) && $showProtocol === 1)
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="shadow-lg">
                                    @if($Finance === 1)
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($Finance === 0)
                                        <span class="badge bg-danger">Declined</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span><br><br>
                                    @endif
                                    @if((auth()->user()->hasRole('Finance') || auth()->user()->hasRole('Admin')) && ! ($Finance === 1 || $Finance === 0))
                                        @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                            @if($approvalLevelStatus->status == 'Approve')
                                                <button class="btn btn-success" wire:click="approve('{{$eventUlid}}', {{3}})">{{$approvalLevelStatus->status}}</button>
                                            @elseif($approvalLevelStatus->status == 'Decline')
                                                <button class="btn btn-danger" wire:click="decline('{{$eventUlid}}', {{3}})">{{$approvalLevelStatus->status}}</button>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

--}}{{-- HoD Approval --}}{{--
<div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>

--}}{{-- HoD Approval --}}{{--
<div class="card-body">
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">

        <div class="row">
            <div class="card col-md-12 bg-transparent border-0">
                <div class="card-header bg-gray-200 shadow-lg">

                    <div class="row col-md-12 p-2 bg-transparent">
                        <div class="col-md-12">
                            <h3><i class="fa fa-check" aria-hidden="true"> Admin Office Approval</i></h3>
                        </div>
                    </div>

                </div>
                @if(isset($Finance) && $Finance === 1)
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="shadow-lg">
                            @if($Admin === 1)
                                <span class="badge bg-success">Approved</span>
                            @elseif($Admin === 0)
                                <span class="badge bg-danger">Declined</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span><br><br>
                            @endif
                            @if((auth()->user()->hasRole('EventsAdmin') || auth()->user()->hasRole('Admin')) && ! ($Admin === 1 || $Admin === 0))
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    @if($approvalLevelStatus->status == 'Approve')
                                        <button class="btn btn-success" wire:click="approve('{{$eventUlid}}', {{4}})">{{$approvalLevelStatus->status}}</button>
                                    @elseif($approvalLevelStatus->status == 'Decline')
                                        <button class="btn btn-danger" wire:click="decline('{{$eventUlid}}', {{4}})">{{$approvalLevelStatus->status}}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>


--}}{{-- HoD Approval --}}{{--


--}}{{-- HoD Approval --}}{{--

<div class="card-body">
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
        <div class="row">
            <div class="card col-md-12 bg-transparent border-0">
                <div class="card-header bg-gray-200 shadow-lg">

                    <div class="row col-md-12 p-2 bg-transparent">
                        <div class="col-md-12">
                            <h3 class="text-info"><i class="fa fa-check" aria-hidden="true"> Facilitators Approval</i></h3>
                        </div>
                    </div>

                </div>
                @if(isset($Admin) && $Admin === 1)
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="shadow-lg">
                            @if($Facilitator === 1)
                                <span class="badge bg-success">Approved</span>
                            @elseif($Facilitator === 0)
                                <span class="badge bg-danger">Declined</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span><br><br>
                            @endif
                            @if((auth()->user()->hasRole('EventsFacilitator') || auth()->user()->hasRole('Admin')) && ! ($Facilitator === 1 || $Facilitator === 0))
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    @if($approvalLevelStatus->status == 'Approve')
                                        <button class="btn btn-success" wire:click="approve('{{$eventUlid}}', {{5}})">{{$approvalLevelStatus->status}}</button>
                                    @elseif($approvalLevelStatus->status == 'Decline')
                                        <button class="btn btn-danger" wire:click="decline('{{$eventUlid}}', {{5}})">{{$approvalLevelStatus->status}}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

--}}{{-- HoD Approval --}}{{--

<div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>

--}}{{-- HoD Approval --}}{{--

<div class="card-body">
<div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
        <div class="row">
            <div class="card col-md-12 bg-transparent border-0">
                <div class="card-header bg-gray-200 shadow-lg">
                    <div class="row col-md-12 p-2 bg-transparent">
                        <div class="col-md-12">
                            <h3 class="text-success"><i class="fa fa-check" aria-hidden="true"> Requester's Confirmation</i></h3>
                        </div>
                    </div>
                </div>
                @if(isset($Facilitator) && $Facilitator === 1)
                <div class="card-body">
                    <div class="table-responsive">
                        <div class="shadow-lg">
                            @if($Requester === 1)
                                <span class="badge bg-success">Approved</span>
                            @elseif($Requester === 0)
                                <span class="badge bg-danger">Declined</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span><br><br>
                            @endif
                            @if((auth()->user()->hasRole('BasicUser') || auth()->user()->hasRole('Admin')) && ! ($Requester === 1 || $Requester === 0))
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    @if($approvalLevelStatus->status == 'Approve')
                                        <button class="btn btn-success" wire:click="approve('{{$eventUlid}}', {{6}})">{{$approvalLevelStatus->status}}</button>
                                    @elseif($approvalLevelStatus->status == 'Decline')
                                        <button class="btn btn-danger" wire:click="decline('{{$eventUlid}}', {{6}})">{{$approvalLevelStatus->status}}</button>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
<div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>--}}
    {{-- HoD Approval --}}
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

</div>

