<div>
   {{-- <div wire:loading>
       Loading...
   </div> --}}
   <style>
    canvas {
    /* max-width: 700px; */
    max-height: 500px;
    /* margin: auto; */
}
   </style>

    {{-- <div>
        <div class="col-2" style="float: left; margin-left: 15px;">
            <button class="btn btn-primary" style="width:200px">
                <a onclick="downloadWithNotification('{{ route('download-report') }}?year={{ $selectedYear }}')" class="text-light" style="font-size:14px;" download>
                    <i class="fa fa-download" aria-hidden="true"></i> Download Report
                </a>
            </button>
        </div>

        <div class="col-2" style="float: right; margin-right: 20px;">
            <select wire:model="selectedYear" id="selectedYear" name="selectedYear" class="form-control">
                <label for="yearFilter" class="form-label">Filter</label>

                @for ($year = $currentYear; $year >= ($currentYear - 10); $year--)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endfor
            </select>
        </div>
    </div> --}}

    {{-- <br><br> --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row mb-4 m-3">
        <div class="card">
            <div class="card-header">
                <h2 class="h4 text-gray-700">Download Events Report</h2>
                <div class="row mt-1">
                    <div role="separator" class="dropdown-divider my-2 border border-1 border-gray-300"></div>
                </div>
                <form method="POST" action="{{ route('download.report') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="startDate" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="startDate" name="startDate"
                                value="{{ old('startDate') }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="endDate" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="endDate" name="endDate"
                                value="{{ old('endDate') }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="venue" class="form-label">Select Venue</label>
                            <select class="form-select custom-select" name="selectedVenue" id="venue">
                                <option value="">All Venues</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}"
                                        {{ old('selectedVenue') == $venue->id ? 'selected' : '' }}>
                                        {{ $venue->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Download Report</button>
                </form>
            </div>
        </div>
    </div>

{{--    <div class="col-2" style="float: right; margin-right: 20px;">--}}
{{--        --}}{{--            <label for="yearFilter" class="form-label">Filter</label>--}}
{{--        <select wire:model="selectedYear" id="selectedYear" name="selectedYear" class="form-control">--}}
{{--            <label for="yearFilter" class="form-label">Filter</label>--}}

{{--            @for ($year = $currentYear; $year >= ($currentYear - 10); $year--)--}}
{{--                <option value="{{ $year }}">{{ $year }}</option>--}}
{{--            @endfor--}}
{{--        </select>--}}
{{--    </div><br><br>--}}
    <div class="row" style="margin-left:10px;">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-calendar-check"></i> Total Events Held</h5>
                    <p class="card-text h2">{{ $eventCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4" >
            <div class="card border-0 shadow">
                <div class="card-body">
                <h5 class="card-title text-primary"><i class="fas fa-calendar-check"></i>  Events Pending Approval</h5>
                    <p class="card-text h2">{{ $pendingApproval }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                <h5 class="card-title text-primary"><i class="fas fa-calendar-check"></i>  Approved Events</h5>
                    <p class="card-text h2">{{ $approvedEvents }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-users"></i> Total Guests Hosted</h5>
                    <p class="card-text h2">{{ $totalGuests }}</p>
                </div>
            </div>
        </div>

        <!-- Start Total Events per Department-->
        <div class="col-md-6 mb-4" style="width:49.5%">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-bar"></i> Events per Department</h5>

                    <!-- Check if there is no data -->
                    @if ($departmentEvents->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year.
                        </div>
                    @else
                        <!-- Render the chart if there is data -->
                        <canvas id="eventsPerDepartmentChart"></canvas>
                    @endif
                 </div>
            </div>
        </div>
        <!-- End Total Events per Department-->

        <!-- Start Total Events per Venue -->
        <div class="col-md-6 mb-4" style="width:49.5%">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-bar"></i> Events per Venue</h5>

                    <!-- Check if there is no data -->
                    @if ($venueEvents->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year in venues.
                        </div>
                    @else
                        <!-- Render the chart if there is data -->
                        <canvas id="eventsPerVenueChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <!-- End Total Events per Venue -->

        <!-- Start Event Types Donut Graph -->
        <div class="col-md-6 mb-4" style="width:49.5%;">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-pie"></i> Internal vs External Events</h5>

                    <!-- Check if there is no data -->
                    @if ($eventTypes->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year.
                        </div>
                    @else
                        <!-- Render the donut graph if there is data -->
                        <canvas id="eventTypeChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <!-- End Event Types Donut Graph -->

        <!-- Start Approved vs Unapproved Events Pie Chart -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-pie"></i> Approved vs Unapproved Events</h5>

                    <!-- Check if there is no data -->
                    @if ($approvedVsUnapprovedEvents->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year.
                        </div>
                    @else
                        <!-- Render the pie chart if there is data -->
                        <canvas id="approvedVsUnapprovedChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
                        <!-- Start Facilitators Per Event-->
        <div class="col-md-6 mb-4" style="width:49.5%">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-bar"></i>Facilitators Per Event</h5>

                    <!-- Check if there is no data -->
                    @if ($eventFacilitators->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year in Event.
                        </div>
                    @else
                        <!-- Render the chart if there is data -->
                        <canvas id="FacilitatorsPerEvent"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <!-- End Facilitators Per Event -->
                <!-- Start Total Event Guests-->
        <div class="col-md-6 mb-4" style="width:49.5%">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-bar"></i>Guests per Event</h5>

                    <!-- Check if there is no data -->
                    @if ($eventGuests->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year in Event.
                        </div>
                    @else
                        <!-- Render the chart if there is data -->
                        <canvas id="GuestsperEventChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <!-- End total Event guests Pie Chart -->
        <!-- Start Most Requested Facilitator Items-->
        <div class="col-md-12 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-chart-bar"></i>Most Requested Facilitator Items</h5>

                    <!-- Check if there is no data -->
                    @if ($mostRequestedItems->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            No data available for the selected year in Event.
                        </div>
                    @else
                        <!-- Render the chart if there is data -->
                        <canvas id="mostRequestedItemsChart"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <!-- End Most Requested Facilitator Items -->
    </div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
<script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

        $(document).ready(function() {
            $("#venue").customselect();
        });
    </script>
    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.on('chartDataUpdated', (data) => {
                // console.log(data);
                updateDepartmentChart(data);
                updateVenueChart(data);
                updateEventTypeChart(data);
                updateApprovedVsUnapprovedChart(data);
                updateEventGuestsChart(data);
                updateMostRequestedItemsChart(data);
                updateEventFacilitatorsChart(data);
            });
             // Convert variable to string
            // Check if initial department data is available
            const initialDepartmentData = @json($departmentEvents);
            if (initialDepartmentData.length > 0) {
                updateDepartmentChart({
                    eventCounts: initialDepartmentData.map(item => item.event_count),
                    departmentAbbrs: initialDepartmentData.map(item => item.dept_abbr),
                });
            }

            // Check if initial venue data is available
            const initialVenueData = @json($venueEvents);
            if (initialVenueData.length > 0) {
                updateVenueChart({
                    venueEventCounts: initialVenueData.map(item => item.event_count),
                    venueNames: initialVenueData.map(item => item.venue_name),
                });
            }

            // Check if initial event type data is available
            const initialEventTypeData = @json($eventTypes);
            if (initialEventTypeData.length > 0) {
                updateEventTypeChart({
                    eventTypes: initialEventTypeData.map(item => item.event_count),
                    eventTypeLabels: initialEventTypeData.map(item => `${item.event_type} (${item.campus_name})`),
                });
            }

            // Check if initial approved vs unapproved data is available
            const initialApprovedVsUnapprovedData = @json($approvedVsUnapprovedEvents);
            if (initialApprovedVsUnapprovedData.length > 0) {
                updateApprovedVsUnapprovedChart({
                    approvedVsUnapprovedEventsCount: initialApprovedVsUnapprovedData.map(item => item.event_count),
                    eventApprovalsLabels: initialApprovedVsUnapprovedData.map(item => item.approval_status),
                });
            }

            // Check if initial event Guests data is available
            const initialEventGuestsData = @json($eventGuests);
            if (initialEventGuestsData.length > 0) {
                updateEventGuestsChart({
                    eventGuestCounts: initialEventGuestsData.map(item => item.guest_count),
                    eventGuestsLabels: initialEventGuestsData.map(item => item.event_title),
                });
            }

            const initialMostRequestedItemsData = @json($mostRequestedItems);
            if (initialMostRequestedItemsData.length > 0) {
                updateMostRequestedItemsChart({
                    mostRequestedItemsCount: initialMostRequestedItemsData.map(item => item.usage_count),
                    mostRequestedItemsLabels: initialMostRequestedItemsData.map(item => item.facilitator_item_name),
                });
            }

            const eventFacilitatorsData = @json($eventFacilitators);
            if (eventFacilitatorsData.length > 0) {
                updateEventFacilitatorsChart({
                    eventFacilitatorsCount: eventFacilitatorsData.map(item => item.facilitator_count),
                    eventFacilitatorsLabels: eventFacilitatorsData.map(item => item.event_title),
                });
            }
        });

        function updateDepartmentChart(data) {
            const ctx = document.getElementById('eventsPerDepartmentChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.departmentAbbrs,
                    datasets: [{
                        label: 'Events per Department',
                        data: data.eventCounts,
                        backgroundColor: '#00008b',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }


        function updateVenueChart(data) {
            const ctx = document.getElementById('eventsPerVenueChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.venueNames,
                    datasets: [{
                        label: 'Events per Venue',
                        data: data.venueEventCounts,
                        backgroundColor: '#00008b',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        function updateEventFacilitatorsChart(data) {
            const ctx = document.getElementById('FacilitatorsPerEvent').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.eventFacilitatorsLabels,
                    datasets: [{
                        label: 'Facilitators Per Event',
                        data: data.eventFacilitatorsCount.map(count => count ?? 0),
                        backgroundColor: '#00008b',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        function updateMostRequestedItemsChart(data) {
            const ctx = document.getElementById('mostRequestedItemsChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.mostRequestedItemsLabels,
                    datasets: [{
                        label: 'Most Requested Facilitator Item',
                        data: data.mostRequestedItemsCount.map(count => count ?? 0),
                        backgroundColor: '#00008b',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }


        function updateEventGuestsChart(data) {
            const ctx = document.getElementById('GuestsperEventChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.eventGuestsLabels,
                    datasets: [{
                        label: 'Guests per Event',
                        data: data.eventGuestCounts.map(count => count ?? 0),
                        backgroundColor: '#00008b',
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }



        function updateEventTypeChart(data) {
            const ctx = document.getElementById('eventTypeChart').getContext('2d');
            new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.eventTypeLabels,
            datasets: [{
                data: data.eventTypes,
                backgroundColor: ['#00008b', '#b78727', '#ff6347', '#32cd32', '#ff69b4', '#ffa500'],
            }]
            },
            options: {
                responsive: true,
            // cutout: '50%',
            }
            });
        }


        function updateApprovedVsUnapprovedChart(data) {
            const colors = data.eventApprovalsLabels.map(label => {
                return label === 'Approved' ? '#008000' : label === 'Unapproved' ? '#8b0000' : '#000000';
            });

            const ctx = document.getElementById('approvedVsUnapprovedChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: data.eventApprovalsLabels,
                    datasets: [{
                        data: data.approvedVsUnapprovedEventsCount,
                        backgroundColor: colors,
                    }]
                },
                options: {
                    responsive: true,
                }
            });
        }


        function downloadWithNotification(downloadUrl) {
            var link = document.createElement('a');
            link.href = downloadUrl;
            link.click();

            // Show SweetAlert notification after successful download
            Swal.fire({
                icon: 'success',
                title: 'Download Successful!',
                text: 'The report has been successfully downloaded.',
                showConfirmButton: false,
                timer: 2000 // 2 seconds
            });
        }
    </script>
</div>
