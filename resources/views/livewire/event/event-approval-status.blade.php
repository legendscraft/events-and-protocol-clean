<div>
    <title>{{env('APP_NAME')}} - Event Approval Status</title>
    <div class="py-4">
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
                <li class="breadcrumb-item active" aria-current="page">Event Approval Status</li>
            </ol>
        </nav>
        <div>
            @if (session()->has('message'))
                <div class="alert {{session('alert-class')}}">
                    {{ session('message') }}
                </div>
            @endif
        </div>

        <div class="mb-2 mb-lg-0">
            <h1 class="h4 text-success">Event Approval Status</h1>
            <div class="col-lg-2 p-2" style="margin-left: 15px;" wire:ignore>
                <div class="row">
                    <a href="#eventDetails" class="btn btn-mb btn-info text-white" id="viewBasketBtn">
                        <i class="fa fa-shopping-basket" aria-hidden="true"></i>
                        View All Event Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- HoD Approval --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3 class="text-secondary"><i class="fa fa-check" aria-hidden="true"> HoD Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="shadow-lg">
                                @php $pendingDisplayed = false; @endphp
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    <div class="approval-status">
                                        @if($approvalLevelStatus->status == 'approved')
                                            <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                                        @elseif($approvalLevelStatus->status == 'declined')
                                            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Declined</span>
                                        @elseif(!$pendingDisplayed)
                                            <span class="badge bg-warning" style="font-size: larger;"><i class="fa fa-clock"></i> Pending</span>
                                            @php $pendingDisplayed = true; @endphp
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- HoD Approval --}}

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    {{-- Protocol Office Approval --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="protocolApproval">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check" aria-hidden="true"> Protocol Office Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="shadow-lg">
                                @php $pendingDisplayed = false; @endphp
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    <div class="approval-status">
                                        @if($approvalLevelStatus->status == 'approved')
                                            <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                                        @elseif($approvalLevelStatus->status == 'declined')
                                            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Declined</span>
                                        @elseif(!$pendingDisplayed)
                                            <span class="badge bg-warning" style="font-size: larger;"><i class="fa fa-clock"></i> Pending</span>
                                            @php $pendingDisplayed = true; @endphp
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Protocol Office Approval --}}

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    {{-- Finance Office Approval --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="financeApproval">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3 class="text-danger"><i class="fa fa-check" aria-hidden="true"> Finance Office Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="shadow-lg">
                                @php $pendingDisplayed = false; @endphp
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    <div class="approval-status">
                                        @if($approvalLevelStatus->status == 'approved')
                                            <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                                        @elseif($approvalLevelStatus->status == 'declined')
                                            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Declined</span>
                                        @elseif(!$pendingDisplayed)
                                            <span class="badge bg-warning" style="font-size: larger;"><i class="fa fa-clock"></i> Pending</span>
                                            @php $pendingDisplayed = true; @endphp
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Finance Office Approval --}}

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    {{-- Admin Office Approval --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="adminApproval">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3><i class="fa fa-check" aria-hidden="true"> Admin Office Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="shadow-lg">
                                @php $pendingDisplayed = false; @endphp
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    <div class="approval-status">
                                        @if($approvalLevelStatus->status == 'approved')
                                            <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                                        @elseif($approvalLevelStatus->status == 'declined')
                                            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Declined</span>
                                        @elseif(!$pendingDisplayed)
                                            <span class="badge bg-warning" style="font-size: larger;"><i class="fa fa-clock"></i> Pending</span>
                                            @php $pendingDisplayed = true; @endphp
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Admin Office Approval --}}

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    {{-- Facilitators Approval --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="facilitatorsApproval">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3 class="text-info"><i class="fa fa-check" aria-hidden="true"> Facilitators Approval</i></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="shadow-lg">
                                @php $pendingDisplayed = false; @endphp
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    <div class="approval-status">
                                        @if($approvalLevelStatus->status == 'approved')
                                            <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                                        @elseif($approvalLevelStatus->status == 'declined')
                                            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Declined</span>
                                        @elseif(!$pendingDisplayed)
                                            <span class="badge bg-warning" style="font-size: larger;"><i class="fa fa-clock"></i> Pending</span>
                                            @php $pendingDisplayed = true; @endphp
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Facilitators Approval --}}

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    {{-- Requester's Confirmation --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="requesterConfirmation">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">
                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3 class="text-success"><i class="fa fa-check" aria-hidden="true"> Requester's Confirmation</i></h3>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="shadow-lg">
                                @php $pendingDisplayed = false; @endphp
                                @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                    <div class="approval-status">
                                        @if($approvalLevelStatus->status == 'approved')
                                            <span class="badge bg-success"><i class="fa fa-check-circle"></i> Approved</span>
                                        @elseif($approvalLevelStatus->status == 'declined')
                                            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> Declined</span>
                                        @elseif(!$pendingDisplayed)
                                            <span class="badge bg-warning" style="font-size: larger;"><i class="fa fa-clock"></i> Pending</span>
                                            @php $pendingDisplayed = true; @endphp
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Requester's Confirmation --}}


    <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

    {{-- Begin Event Details --}}
    <div class="card border-1 border-danger shadow" style="margin-left: 15px;" id="eventDetails">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">

                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3><i class="fa fa-list" aria-hidden="true"> All Event Details</i></h3>
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="items-in-cart-list shadow-lg">

                                <div class="col-lg-10 p-2" >
                                    <div class="row">
                                        <div class="col-md-10 m-2 shadow-lg rounded border border-3 border-info p-2">
                                            @foreach($eventDetails  as $eventDetail)
                                                <h4>Event Description</h4>
                                                <p class="h6 text-gray-500" style="margin-left: 15px">{{$eventDetail->purpose}}</p>

                                            @endforeach
                                        </div>
                                        <div class="col-md-10 m-2 shadow-lg rounded border border-3 border-info p-2">
                                            @foreach($eventDetails  as $eventDetail)
                                                <p class="h6 text-gray-500">Event Name: <span class="text-info">{{$eventDetail->title}}</span></p>
                                                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                                <p class="h6 text-gray-500">Department: <span class="text-info">{{$eventDetail->dept_name}} - {{$eventDetail->dept_abbr}}</span></p>

                                                <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>

                                                <p class="h6 text-gray-500">Starts: <span class="text-success">{{date('jS M Y H:i',strtotime($eventDetail->start))}}</span></p>
                                                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                                <p class="h6 text-gray-500">Ends: <span class="text-danger">{{date('jS M Y H:i',strtotime($eventDetail->end))}}</span></p>

                                                <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>

                                                <p class="h6 text-gray-500">Total Attendees: <span class="text-info">{{$eventDetail->no_of_attendees}}</span></p>
                                                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                                <p class="h6 text-gray-500">Has VIP?: <span class="text-info">@if($eventDetail->vip_present == 1) Yes @else No @endif</span></p>

                                                <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>

                                                <p class="h6 text-gray-500">Location: <span class="text-info">{{$eventDetail->venue_type_name}}</span></p>
                                                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                                                <p class="h6 text-gray-500">Venue: <span class="text-info">{{$eventDetail->venue_name}}</span></p>

                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>
                            <div class="shadow-lg">

                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Event Details --}}
    <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

    {{-- Facilitator items --}}
    <div class="card border-1 border-danger shadow" style="margin-left: 15px;" id="eventDetails">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">

                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3><i class="fa fa-list" aria-hidden="true"> Facilitator Item Details</i></h3>
                            </div>
                        </div>

                    </div>

                    <table id="facilitator_items" class="table table-centered table-nowrap mb-0 rounded table-hover">
                        <thead>
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0">Facilitator Name</th>
                            <th class="border-0">Item Name</th>
                            <th class="border-0">Units</th>
                            <th class="border-0">Charges (KSh)</th>

                        </tr>
                        </thead>
                        <tbody>
                        @php $count = 0; @endphp
                        @foreach($eventFacilitationDetails as $eventFacilitationDetail)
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
                            </tr>
                        @endforeach
                    </table>
                    <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>
                    <div class="card-body">
                        <h4>Venue Details</h4>
                        <div class="table-responsive">
                            <div class="items-in-cart-list shadow-lg">
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>
                            <div class="shadow-lg">
                                <table class="table table-centered table-nowrap mb-0 rounded table-hover">
                                    <thead>
                                    <tr>
                                        <th class="border-0">Event Category</th>
                                        <th class="border-0">Item Name (Venue)</th>
                                        <th class="border-0">Event Type</th>
                                        <th class="border-0">Charges (KSH)</th>
                                    </tr>
                                    </thead>
                                    @foreach($eventDetails as $eventDetail)
                                        <tbody>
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
                                            <td>
                                                {{$eventDetail->charges ?? 0}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b>Grand Total</b></td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <b>Ksh
                                                        <?php
                                                        $grandTotal = 0;
                                                        foreach ($eventFacilitationDetails as $eventFacilitationDetail) {
                                                            $grandTotal += $eventFacilitationDetail->units * $eventFacilitationDetail->charges;

                                                        }
                                                        echo number_format($grandTotal + $eventDetail->charges, 2)                                                        ?>
                                                </b>
                                            </td>
                                        </tr>

                                        </tbody>
                                    @endforeach
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
