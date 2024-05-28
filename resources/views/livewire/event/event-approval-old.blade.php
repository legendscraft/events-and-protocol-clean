<div>
    <title>{{env('APP_NAME')}} - Event Approval(s)</title>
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
        {{-- Progress Bar --}}
        <?php
        $totalLevels = 6;
        $completedLevels = 0;

        if ($hodApprovalStatus === 1) $completedLevels++;
        if ($showProtocol === 1) $completedLevels++;
        if ($Finance === 1) $completedLevels++;
        if ($Admin === 1) $completedLevels++;
        if ($Facilitator === 1) $completedLevels++;
        if ($Requester === 1) $completedLevels++;

        $progress = ($completedLevels / $totalLevels) * 100;
        $progress = number_format($progress, 2);
        ?>

            <!-- Render the progress bar in your HTML -->
        <div class="card-body">
            <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="hodApproval">

                <h3 style="margin-left: 25px"><b>Event Approval Progress</b></h3>

                <div class="progress mb-3" style="height: 20px;margin-left: 25px">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{$progress}}%;" aria-valuenow="{{$progress}}" aria-valuemin="0" aria-valuemax="100">{{$progress}}%</div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="card border-1 border-danger shadow" style="margin-left: 15px;" id="eventDetails">
                <div class="card-body" wire:ignore>
                    {{--<h2 class="h4 text-center" style="margin-left: 5px">Event Summary</h2>
                    <div role="separator" class="dropdown-divider border-2 border-info col-md-12"></div>--}}
                    <div class="row">
                        <div class="card col-md-12 bg-transparent border-0">
                            <div class="card-header bg-gray-200 shadow-lg">
                                <div class="row col-md-6 p-2 bg-transparent">
                                    <h3 class="h4"><i class="fa fa-list" aria-hidden="true"> Event Summary (Event Details)</i></h3>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="items-in-cart-list">

                                    <div class="col-lg-11 p-2" >
                                        <div class="row">

                                            <div class="col-lg-3 m-2 shadow border border-1 border-gray-200  p-2">
                                                @foreach($eventDetails  as $eventDetail)
                                                    <h6>Event Name</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{$eventDetail->title}}</p>
                                                    <h6>Event Description</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{$eventDetail->purpose}}</p>
                                                @endforeach
                                            </div>

                                            <div class="col-lg-3 m-2 shadow border border-1 border-gray-200 p-2">
                                                @foreach($eventDetails  as $eventDetail)
                                                    <h6>Starts</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{date('jS M Y H:i',strtotime($eventDetail->start))}}</p>
                                                    <h6>Ends</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{date('jS M Y H:i',strtotime($eventDetail->end))}}</p>
                                                @endforeach
                                            </div>

                                            <div class="col-lg-2 m-2 shadow border border-1 border-gray-200 p-2">
                                                @foreach($eventDetails  as $eventDetail)
                                                    <h6>Attendees</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{$eventDetail->no_of_attendees}}</p>
                                                    <h6>Has VIP?</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">@if($eventDetail->vip_present == 1) Yes @else No @endif</p>
                                                @endforeach
                                            </div>

                                            <div class="col-lg-3 m-2 shadow border border-1 border-gray-200 p-2">
                                                @foreach($eventDetails  as $eventDetail)
                                                    <h6>Location</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{$eventDetail->venue_type_name}}</p>
                                                    <h6>Venue</h6>
                                                    <p class="h4 text-gray-500" style="margin-left: 15px">{{$eventDetail->venue_name}}</p>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div role="separator" class="dropdown-divider border-2 border-gray-200 col-md-12"></div>

                        <div class="card-body">
                            <div class="col-md-12">
                                <h5 class="text-center text-info">Facilitation Items Details</h5>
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
                                        {{--                                        <td class="border-0">--}}
                                        {{--                                            <a href="#" class="d-flex align-items-center">--}}
                                        {{--                                                <div><span class="h6 fw-bolder">{{$eventFacilitationDetail->is_sharable}}</span></div>--}}
                                        {{--                                            </a>--}}
                                        {{--                                        </td>--}}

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
                        </table>

                        <div role="separator" class="dropdown-divider border-2 border-gray-200 col-md-12"></div>

                        <div class="col-md-12">
                            <h5 class="text-center text-info">Venue Facilitation Details</h5>
                        </div>

                        <table class="table table-centered table-nowrap mb-0 rounded table-hover">
                            <thead>
                            <tr>
                                <th class="border-0">Event Category</th>
                                <th class="border-0">Item Name (Venue)</th>
                                <th class="border-0">Event Type</th>
                            </tr>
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

                        <div role="separator" class="dropdown-divider border-2 border-gray-200 col-md-12"></div>

                        <div class="col-md-12 rounded">
                            <h5>Sharable Items</h5>
                            <table class="table table-centered table-nowrap mb-0 rounded table-hover bg-red-100">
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

                            <h4 class="text-white">Total Event Cost (Ksh): {{number_format(($eventCharges + $charges), 2)}}</h4>
                        </div>

                        <div class="col-md-12 bg-info rounded">
                            <h4 class="text-white">Total Event Cost (Ksh): {{number_format(($eventCharges + $charges), 2)}}</h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- HoD Approval Section -->

        <div class="card-body">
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

        {{-- HoD Approval --}}
        <div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>

        {{-- HoD Approval --}}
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

    {{-- HoD Approval --}}
    <div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>

    {{-- HoD Approval --}}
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


    {{-- HoD Approval --}}


    {{-- HoD Approval --}}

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

    {{-- HoD Approval --}}

    <div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>

    {{-- HoD Approval --}}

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
        <div role="separator" class="dropdown-divider border-3 border-gray-400 col-md-12 py-2"></div>
        {{-- HoD Approval --}}
    </div>
</div>
