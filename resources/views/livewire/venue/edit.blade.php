<div>
    <title>{{env('APP_NAME')}} - Show Venue</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Venues</li>
                <li class="breadcrumb-item active" aria-current="page">Show Venues</li>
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
                <h1 class="h4" style="margin-left: 15px">Venues</h1>
                <p class="mb-0" style="margin-left: 15px">
                    Venues :
                    <span class="text-info">{{$this->venues->name}}</span>
                </p>
            </div>
            <div>
                <a href="{{route('venues')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Venues
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:10px;">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <form wire:submit.prevent="update" autocomplete="off">
                            <div class="form-group">
                                <label for="name"> Venue Name</label>
                                <input type="text" class="form-control" id="name" placeholder="E.g STMB" wire:model="name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div><br>

                            <div class="form-group">
                                <label for="description">Venue Description</label>
                                <input type="text" class="form-control" id="description" placeholder="E.g. Sir Thomas Moore Building" wire:model="description">
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div> <br>

                            <div class="form-group">
                                <label for="Capacity">Venue Capacity</label>
                                <input type="number" class="form-control" id="capacity" placeholder="500" wire:model="capacity">
                                @error('capacity') <span class="text-danger">{{ $message }}</span> @enderror
                            </div><br>
                            <div class="form-group">
                                <label for="Capacity">Minimum Booking Time (In Hours)</label>
                                <input type="number" class="form-control" id="capacity" placeholder="E.g. 8 hours" wire:model="min_booking_hours">
                                @error('capacity') <span class="text-danger">{{ $message }}</span> @enderror
                            </div><br>
                            <div class="form-group">
                                <label for="requires_approval">Requires Approval?</label>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="requires_approval" wire:model="requires_approval" @if($requires_approval == 1) checked @endif>
                                    <label class="form-check-label" for="requires_approval">Yes</label>
                                </div>
                                @error('requires_approval')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="requires_approval">Requires Notification?</label>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="requires_notification" wire:model="requires_notification" checked>
                                    <label class="form-check-label" for="requires_notification">Yes</label>
                                </div>
                                @error('requires_notification')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="venue_area_id">Select Venue Area</label>
                                <select class="form-control" id="venue_area_id" wire:model="venue_area">
                                    <option value="">Select Venue Area</option>
                                    @foreach($venueAreas as $venueArea)
                                        <option value="{{ $venueArea->id }}">{{ $venueArea->name }}</option>
                                    @endforeach
                                </select>
                                @error('venue_area') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mt-2">
                                <div class="mb-3">
                                    <span class="h6 fw-bold">Status</span>
                                </div>
                                <div class="form-group">
                                    <select class="form-control" wire:model="active">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group mt-2">
                                <div class="mb-3">
                                    <span class="h6 fw-bold">Assign Venue Approver</span>
                                </div>
                                <div class="form-group">
                                    @if($eventAdmins->count() > 0)
                                        <select class="form-control" wire:model="assigned_venue_approver">
                                            <option value="">Select</option>
                                            @foreach($eventAdmins as $eventAdmin)
                                                <option value="{{ $eventAdmin->id }}">
                                                    {{ $eventAdmin->last_name . ' ' . $eventAdmin->other_names . ' | Department: ' . $eventAdmin->dept_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('statuses')
                                        <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    @else
                                        <div class="alert alert-danger mt-3">
                                            <p>No users with the <strong>EventsAdmin</strong> role have been found</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3">
                                {{--<button type="submit" class="btn btn-danger">Edit Department</button>--}}
                                <button type="button" class="btn btn-danger" wire:click="update">Edit Venue Area</button>
                            </div>
                        </form>
                        <div class="alert alert-info mt-3">
                            <p class="h5">Current Venue Approvers:</p>
                            @if($venueApprovers->count() > 0)
                                <ol>
                                    @foreach($venueApprovers as $venueApprover)
                                        <li>{{$venueApprover->last_name.' '.$venueApprover->other_names.' | Department: '.$venueApprover->dept_name}}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p>No venue approvers have been assigned</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-7 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div class="chart-area" wire:ignore>
                            <canvas id="VenueBreakdownChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{--<script type="text/javascript">
    window.$wireui.notify({
        title: 'Profile saved!',
        description: 'Your profile was successfully saved',
        icon: 'success'
    })
</script>--}}

<script>
    $(document).ready(function() {
        // Javascript method's body can be found in assets/js/demos.js
        demo.initDashboardPageCharts();
    });
</script>
<script>
    $(document).ready(function() {
        var labels = [];
        var data = [];
        var backgroundColor = [];
        var backgroundColorDeclaration = [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)'
        ];
        const venues = JSON.parse('<?php print_r($Venues);?>');
        for (const [key, value] of Object.entries(venues)) {
            labels.push(key.split('_').join(' '));
            data.push(value);
            // backgroundColor.push('#00c0ef');
            // The lines below select a random background color from the array
            const random = Math.floor(Math.random() * backgroundColorDeclaration.length);
            backgroundColor.push(backgroundColorDeclaration[random]);
        }
        //-------------
        //- BAR CHART FOR Venue Area-
        //-------------
        // Get context with jQuery - using jQuery's .get() method.
        var donutChartCanvas = $('#VenueBreakdownChart').get(0).getContext('2d')
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Venues',
                    data: data,
                    backgroundColor : backgroundColor,
                }
            ]
        }
        var donutOptions = {
            maintainAspectRatio : true,
            responsive : true,
            locale: 'en-US'
        }
        // Create pie, bar or donut chart
        // You can switch between pie, bar and donut using the method below.
        new Chart(donutChartCanvas, {
            type: 'bar',
            data: donutData,
            options: donutOptions
        })
    });
</script>

