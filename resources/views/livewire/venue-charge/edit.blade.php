<div>
    <title>{{env('APP_NAME')}} - Show Venue Charge</title>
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
                <li class="breadcrumb-item active" aria-current="page">Show Venue Charge</li>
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
                <p class="mb-0" style="margin-left: 15px">
                    Venue Charge :
                    <span class="text-info">{{$this->venue_charges->name}}</span>
                </p>
            </div>
            <div>
                <a href="{{route('venueCharge')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Venue Charges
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
                                <label for="active">Select Venue</label>
                                <select class="form-control" id="venue" wire:model="venue_id">
                                    <option value="">Select Venue</option>
                                    @if($venues)
                                        @foreach($venues as $v)
                                            <option value="{{$v->id}}">{{ $v->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('venue') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="active">Select Event Type</label>
                                <select class="form-control" id="event_type" wire:model="event_type_id">
                                    <option value="">Select Event Type</option>
                                    @if($event_types)
                                        @foreach($event_types as $et)
                                            <option value="{{$et->id}}">{{ $et->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('event_type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="active">Select Event Owner</label>
                                <select class="form-control" id="event_owner" wire:model="event_owner_id">
                                    <option value="">Select Event Owner</option>
                                    @if($event_owner_types)
                                        @foreach($event_owner_types as $et)
                                            <option value="{{$et->id}}">{{ $et->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('event_owner') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="name">Venue Charge</label>
                                <input type="number" class="form-control" id="charges" placeholder="E.g Ksh 10000" wire:model="charges">
                                @error('charges') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="name">Charge Per Capacity</label>
                                <input type="number" class="form-control" id="charge_per_capacity" placeholder="E.g Ksh 10000" wire:model="charge_per_capacity">
                                @error('charges_per_capacity') <span class="text-danger">{{ $message }}</span> @enderror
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


                            <div class="mt-3">
                                {{--<button type="submit" class="btn btn-danger">Edit Department</button>--}}
                                <button type="button" class="btn btn-danger" wire:click="update">Edit Venue Charge</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-7 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div class="chart-area" wire:ignore>
                            <canvas id="VenueChargesBreakdownChart"></canvas>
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
        const venue_charges = JSON.parse('<?php print_r($VenueCharges);?>');
        for (const [key, value] of Object.entries(venue_charges)) {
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
        var donutChartCanvas = $('#VenueChargesBreakdownChart').get(0).getContext('2d')
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Venue Charges',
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
