<main>
    <link rel="stylesheet" href="/assets/plugins/customselect/css/jquery-customselect.css">
    <div>
        <title>{{env('APP_NAME')}} - Edit Event Approver</title>
        <div class="py-4">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Event Approver</li>
                    <li class="breadcrumb-item active" aria-current="page">Show Event Approver</li>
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
                    <h1 class="h4" style="margin-left: 15px">Event Approver</h1>
                    <p class="mb-0" style="margin-left: 15px">
                        Edit Event Approver:
                        <span class="text-info">{{$this->approver->approval_level_id}}</span>
                    </p>
                </div>
                <div>
                    <a href="{{route('eventApprover')}}" class="btn btn-warning d-inline-flex align-items-center">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                        &nbsp;View Event Approver
                    </a>
                </div>
            </div>
        </div>

        <div class="row" style="margin-left:10px;">
            <div class="col-6 col-sm-12 col-xl-4 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <div class="row d-block d-xl-flex align-items-center">
                            <form wire:submit.prevent="update" autocomplete="off">

                                <div class="form-group mt-2" wire:ignore>
                                    <label for="name">Approver name</label>
                                    <select wire:model="user_id" class="form-control custom-select" id="user_id">
                                        <option value="">Select a User</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->other_names }}</option>
                                        @endforeach
                                    </select>
                                    @error('user_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group mt-2" wire:ignore>
                                    <label for="description">Approve Department</label>
                                    <select wire:model="department_id" class="form-control custom-select" id="department_id">
                                        <option value="">Select a Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->dept_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('department_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            <div class="form-group mt-2">
                                    <label for="description">Approver Level</label>
                                    <select wire:model="approval_level_id" class="form-control">
                                        <option value="">Select Approval Level</option>
                                        @foreach($approval_levels as $approval_level)
                                            <option value="{{ $approval_level->id }}">{{ $approval_level->level }}</option>
                                        @endforeach
                                    </select>
                                    @error('approval_level_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="can_approve_own_requests">Can Approve Own Event Requests?</label>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="can_approve_own_requests" wire:model="can_approve_own_requests" checked>
                                        <label class="form-check-label" for="can_approve_own_requests">Yes</label>
                                    </div>
                                    @error('can_approve_own_requests')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="active">Status</label>
                                    <select class="form-control" id="status" wire:model="active">
                                        <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                    </select>
                                    @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="mt-3">
                                    {{--<button type="submit" class="btn btn-danger">Edit Facilitator Item</button>--}}
                                    <button type="button" class="btn btn-danger" wire:click="update">Edit Event Approver</button>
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
                                <canvas id="EventApproversBreakdownChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    {{-- <script>

        $(document).ready(function() {
            $("#department_id").customselect();
        });
    </script> --}}
    <script>
        $(document).ready(function() {
            demo.initDashboardPageCharts();
        });
    </script>

    <script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>
    <script>
        document.addEventListener('livewire:load', function () {
            // Initialize custom select plugin
            $('#user_id').customselect();

            // Update Livewire when the value changes
            $('#user_id').on('change', function () {
                let selectedValue = $(this).val();
                @this.set('user_id', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#user_id').customselect();
            });
        });
    </script>
    <script>
        document.addEventListener('livewire:load', function () {
            // Initialize custom select plugin
            $('#department_id').customselect();

            // Update Livewire when the value changes
            $('#department_id').on('change', function () {
                let selectedValue = $(this).val();
                @this.set('department_id', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#department_id').customselect();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            var labels = [];
            var data = [];
            var backgroundColor = [];
            var hoverBackgroundColor = [];

            const approvers = JSON.parse(`{!! $approversPerDepartment !!}`);

            console.log(approvers);

            approvers.forEach((approver, index) => {
                labels.push(approver.department_name);
                data.push(approver.total);

                // Generate a random color for each slice of the pie
                const randomColor = `rgba(${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, 0.7)`;
                const randomHoverColor = `rgba(${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, 1)`;
                backgroundColor.push(randomColor);
                hoverBackgroundColor.push(randomHoverColor);
            });

            // Debugging: log labels and data arrays
            console.log(labels);
            console.log(data);

            // Chart data and options
            var chartData = {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColor,
                    hoverBackgroundColor: hoverBackgroundColor,
                }]
            };

            var chartOptions = {
                maintainAspectRatio: true,
                responsive: true,
                locale: 'en-US',
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return `${tooltipItem.label}: ${tooltipItem.raw}`;
                            }
                        }
                    }
                }
            };

            // Create the pie chart
            var ctx = $('#EventApproversBreakdownChart').get(0).getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: chartData,
                options: chartOptions
            });
        });
    </script>
</main>
