<main>
    <link rel="stylesheet" href="/assets/plugins/customselect/css/jquery-customselect.css">
<div>
    <title>{{env('APP_NAME')}} - Show Facilitator</title>
    {{-- <link href="/public/assests/plugins/customselect/css/jquery-customselect.css" rel="stylesheet" /> --}}
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Facilitators</li>
                <li class="breadcrumb-item active" aria-current="page">Show Facilitator</li>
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
                <h1 class="h4" style="margin-left: 15px">Facilitators</h1>
                <p class="mb-0" style="margin-left: 15px">
                    Edit Facilitator :
                    <span class="text-info">{{$this->facilitator->name}}</span>
                </p>
            </div>
            <div>
                <a href="{{route('facilitator')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Facilitators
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
                            <div class="form-group mt-2" wire:ignore>
                                <label for="department_id">Department *</label>
                                <select wire:model="department_id" class="form-control custom-select" id="department_id">
                                    <option value="">Select a Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->dept_name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mt-2">
                                <label for="name">Facilitator name *</label>
                                <input type="text" class="form-control" id="name" placeholder="E.g. cafeteria" wire:model="name" readonly>
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="requires_notification">Do you want to enable Notifications?</label>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="requires_notification" wire:model="requires_notification" checked>
                                    <label class="form-check-label" for="requires_notification">Yes</label>
                                </div>
                                @error('requires_notification')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            @if($requires_notification)
                            <div class="form-group mt-2">
                                <label for="email">Email</label>
                                <input type="text" class="form-control" id="email" placeholder="E.g. cafeteria@strathmore.edu" wire:model="email">
                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            @endif
                            <div class="form-group mt-2">
                                <label for="description">Description</label>
                                <textarea cols="10" rows="4" class="form-control" id="description" placeholder="E.g. Cafeteria ..." wire:model="description"></textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="min_booking_hours">Minimum Booking Time (In Hours) *</label>
                                <select class="form-control" id="min_booking_hours" wire:model="min_booking_hours">
                                    <option value="">Select Hours</option>
                                    @for ($i = 0; $i <= 72; $i++)
                                        <option value="{{ $i }}">{{ $i }} hours</option>
                                    @endfor
                                </select>
                                @error('min_booking_hours') <span class="text-danger">{{ $message }}</span> @enderror
                            </div><br>
                            <div wire:ignore class="form-group">
                                <label for="approvers">Selected Approvers</label><br>
                                <div class="row">
                                    <div class="col-12">
                                        <select class="form-control" id="approvers" multiple>
                                            @foreach($users as $user)
                                                <option value="{{ $user->id }}"
                                                        {{ in_array($user->id, $selectedApprovers) ? 'selected' : '' }}>
                                                        {{ $user->other_names }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="active">Status *</label>
                                <select class="form-control" id="status" wire:model="active">
                                    <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                </select>
                                @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="mt-3">
                                {{--<button type="submit" class="btn btn-danger">Edit Facilitator</button>--}}
                                <button type="button" class="btn btn-danger" wire:click="update">Edit Facilitator</button>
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
                            <canvas id="facilitatorsBreakdownChart"></canvas>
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
{{-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script> --}}
{{-- <script src="/public/assests/plugins/customselect/js/jquery-customselect.js"></script> --}}
<script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>
<script>
    document.addEventListener('livewire:load', function () {
        initializeCustomSelect();

        $('#department_id').on('change', function () {
            let selectedValue = $(this).val();
            console.log('Selected Department ID:', selectedValue);
            @this.set('department_id', selectedValue);
        });

        Livewire.hook('message.processed', () => {
            $('#department_id').customselect('destroy');
            initializeCustomSelect();
        });
    });

    function initializeCustomSelect() {
        $('#department_id').customselect();
    }
</script>

    <script>
        document.addEventListener('livewire:load', function () {
            $('#approvers').select2({
                theme: 'bootstrap4'
            }).on('change', function () {
            @this.set('selectedApprovers', $(this).val());
            });
        });
    </script>

{{-- <script>

    $(document).ready(function() {
        $("#department_id").customselect();
    });
</script> --}}
<script>
    $(document).ready(function() {
        // Javascript method's body can be found in assets/js/demos.js
        demo.initDashboardPageCharts();
    });
</script>
<script>
    $(document).ready(function(){
        initChartJs()
    });
    function initChartJs() {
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
        const facilitators = JSON.parse('<?php print_r($facilitators);?>');
        for (const [key, value] of Object.entries(facilitators)) {
            labels.push(key.split('_').join(' '));
            data.push(value);
            // backgroundColor.push('#00c0ef');
            // The lines below select a random background color from the array
            const random = Math.floor(Math.random() * backgroundColorDeclaration.length);
            backgroundColor.push(backgroundColorDeclaration[random]);
        }
        //-------------
        //- BAR CHART FOR FACILITATORS-
        //-------------
        // Get context with jQuery - using jQuery's .get() method.
        var donutChartCanvas = $('#facilitatorsBreakdownChart').get(0).getContext('2d')
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Facilitators',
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
    }
</script>

</main>
