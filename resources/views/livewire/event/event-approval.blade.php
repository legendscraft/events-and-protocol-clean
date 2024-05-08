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
        <div class="card-body">
            <div class="card border-1 border-danger shadow" style="margin-left: 15px;" id="eventDetails">
                <div class="card-body" wire:ignore>
                    <h2 style="margin-left: 5px">Event Summary</h2>
                    <div class="row">
                        <div class="card col-md-6 bg-transparent border-0">
                            <div class="card-header bg-gray-200 shadow-lg">

                                <div class="row col-md-6 p-2 bg-transparent">
                                    <div class="col-md-10">
                                        <h3><i class="fa fa-list" aria-hidden="true"> All Event Details</i></h3>
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <div class="items-in-cart-list shadow-lg">

                                        <div class="col-lg-10 p-2" >
                                            <div class="row">
                                                <div class="col-lg-10 m-2 shadow-lg rounded border border-3 border-info p-2">
                                                    @foreach($eventDetails  as $eventDetail)
                                                        <h4>Event Description</h4>
                                                        <p class="h6 text-gray-500" style="margin-left: 15px">{{$eventDetail->purpose}}</p>

                                                    @endforeach
                                                </div>
                                                <div class="col-md-12 m-2 shadow-lg rounded border border-3 border-info p-2">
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
                                </div>
                            </div>
                        </div>
                        <div class="card col-md-6 bg-transparent border-0">
                            <div class="card-header bg-gray-200 shadow-lg">

                                <div class="row col-md-6 p-2 bg-transparent">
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
                            </table><br>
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
            </div><br>
            {{-- <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div><br> --}}

            <!-- HoD Approval Section -->
            @if(isset($hodApprovalStatus))
                <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="hodApproval">
                    <div class="card-body">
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
                                            @if($hodApprovalStatus === 1)
                                                <span class="badge bg-success">Approved</span><br><br>
                                            @elseif($hodApprovalStatus === 0)
                                                <span class="badge bg-danger">Declined</span><br><br>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span><br><br>
                                            @endif

                                            @if(auth()->user()->hasRole('HoD') && ! ($hodApprovalStatus === 1 || $hodApprovalStatus === 0))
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
                            </div>
                        </div>
                    </div>
                </div>
                <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>
            @endif
            <!-- Protocol Approval Section -->
            @if(isset($hodApprovalStatus) && $hodApprovalStatus === 1)
                {{-- HoD Approval --}}
                <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
                    <div class="card-body" >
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
                                        {{-- <div class="shadow-lg">
                                            @foreach($approvalLevelStatuses as $approvalLevelStatus)
                                                <button class="btn btn-warning">{{$approvalLevelStatus->status}}</button>
                                            @endforeach
                                        </div> --}}
                                        <div class="shadow-lg">
                                            @if($showProtocol === 1)
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($showProtocol === 0)
                                                <span class="badge bg-danger">Declined</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span><br><br>
                                            @endif
                                            @if(auth()->user()->hasRole('EventsAdmin') && ! ($showProtocol === 1 || $showProtocol === 0))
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
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        {{-- HoD Approval --}}
        <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

        @endif

        {{-- HoD Approval --}}
        @if(isset($showProtocol) && $showProtocol === 1)
            <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
                <div class="card-body">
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
                                        <div class="shadow-lg">
                                            @if($Finance === 1)
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($Finance === 0)
                                                <span class="badge bg-danger">Declined</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span><br><br>
                                            @endif
                                            @if(auth()->user()->hasRole('Finance') && ! ($Finance === 1 || $Finance === 0))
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- HoD Approval --}}
            <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

        @endif

        {{-- HoD Approval --}}
        @if(isset($Finance) && $Finance === 1)

            <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
                <div class="card-body">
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
                                <div class="shadow-lg">
                                    @if($Admin === 1)
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($Admin === 0)
                                        <span class="badge bg-danger">Declined</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span><br><br>
                                    @endif
                                    @if(auth()->user()->hasRole('EventsAdmin') && ! ($Admin === 1 || $Admin === 0))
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
                    </div>
                </div>
            </div>
    </div>
    <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

    @endif
    {{-- HoD Approval --}}


    {{-- HoD Approval --}}
    @if(isset($Admin) && $Admin === 1)
        <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
            <div class="card-body">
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
                                    @if($Facilitator === 1)
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($Facilitator === 0)
                                        <span class="badge bg-danger">Declined</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span><br><br>
                                    @endif
                                    @if(auth()->user()->hasRole('EventsFacilitator') && ! ($Facilitator === 1 || $Facilitator === 0))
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
                    </div>
                </div>
            </div>
        </div>
        <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

    @endif
    {{-- HoD Approval --}}


    {{-- HoD Approval --}}
    @if(isset($Facilitator) && $Facilitator === 1)
        <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
            <div class="card-body">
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
                                    @if($Requester === 1)
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($Requester === 0)
                                        <span class="badge bg-danger">Declined</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span><br><br>
                                    @endif
                                    @if(auth()->user()->hasRole('BasicUser') && ! ($Requester === 1 || $Requester === 0))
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
                </div>
            </div>
        </div>
        <div role="separator" class="dropdown-divider border-4 border-danger col-md-12"></div>

    @endif
    {{-- HoD Approval --}}
</div>
