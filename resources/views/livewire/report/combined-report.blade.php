<div>
{{--    <div wire:loading>--}}
{{--        Loading...--}}
{{--    </div>--}}

    <div>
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
    </div>
    <br><br>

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
                        <div id="eventsPerDepartmentChart"></div>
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
                        <div id="eventsPerVenueChart"></div>
                    @endif
                </div>
            </div>
        </div>
        <!-- End Total Events per Venue -->

        <!-- Start Event Types Donut Graph -->
        <div class="col-md-6 mb-4" style="width:49.5%">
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
                        <div id="eventTypeChart"></div>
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
                        <div id="approvedVsUnapprovedChart"></div>
                    @endif
                </div>
            </div>
        </div>
                        <!-- Start Total Event Guests-->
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
                        <div id="FacilitatorsPerEvent"></div>
                    @endif
                </div>
            </div>
        </div>
        <!-- End total Event guests Pie Chart -->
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
                        <div id="GuestsperEventChart"></div>
                    @endif
                </div>
            </div>
        </div>
        <!-- End total Event guests Pie Chart -->
        <!-- Start Total Event Guests-->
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
                        <div id="mostRequestedItemsChart"></div>
                    @endif
                </div>
            </div>
        </div>
        <!-- End total Event guests Pie Chart -->
    </div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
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
                    eventTypeLabels: initialEventTypeData.map(item => item.event_type),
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
            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                },
                series: [{
                    name: 'Events per Department',
                    data: data.eventCounts,
                }],
                xaxis: {
                    categories: data.departmentAbbrs,
                },
                colors: ['#00008b'],
            };

            const chart = new ApexCharts(document.querySelector("#eventsPerDepartmentChart"), options);
            chart.render();
        }

        function updateVenueChart(data) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                },
                series: [{
                    name: 'Events per Venue',
                    data: data.venueEventCounts,
                }],
                xaxis: {
                    categories: data.venueNames,
                },
                colors: ['#00008b'],
            };

            const chart = new ApexCharts(document.querySelector("#eventsPerVenueChart"), options);
            chart.render();
        }

        function updateEventFacilitatorsChart(data) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                },
                series: [{
                    name: 'Facilitators Per Event',
                    data: data.eventFacilitatorsCount.map(count => count ?? 0),
                }],
                xaxis: {
                    categories: data.eventFacilitatorsLabels,
                },
                colors: ['#00008b'],
            };

            const chart = new ApexCharts(document.querySelector("#FacilitatorsPerEvent"), options);
            chart.render();
        }

        function updateMostRequestedItemsChart(data) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                },
                series: [{
                    name: 'Most Requested Facilitator Item',
                    data: data.mostRequestedItemsCount.map(count => count ?? 0),
                }],
                xaxis: {
                    categories: data.mostRequestedItemsLabels,
                },
                colors: ['#00008b'],
            };

            const chart = new ApexCharts(document.querySelector("#mostRequestedItemsChart"), options);
            chart.render();
        }

        function updateEventGuestsChart(data) {
            const options = {
                chart: {
                    type: 'bar',
                    height: 350,
                },
                series: [{
                    name: 'Guests per Event',
                    data: data.eventGuestCounts.map(count => count ?? 0), // Handle undefined or null values
                }],
                xaxis: {
                    categories: data.eventGuestsLabels,
                },
                colors: ['#00008b'],
            };

            const chart = new ApexCharts(document.querySelector("#GuestsperEventChart"), options);
            chart.render();
        }


        function updateEventTypeChart(data) {
            const options = {
                chart: {
                    type: 'donut',
                    height: 350,
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '50%'
                        }
                    }
                },
                series: data.eventTypes,
                labels: data.eventTypeLabels,
                colors: ['#00008b', '#b78727'],
            };

            const chart = new ApexCharts(document.querySelector("#eventTypeChart"), options);
            chart.render();
        }

        function updateApprovedVsUnapprovedChart(data) {
            const colors = data.eventApprovalsLabels.map(label => {
                if (label === 'Approved') return '#008000'; // Green for Approved
                if (label === 'Unapproved') return '#8b0000'; // Red for Unapproved
                return '#000000'; // Default color for any other labels
            });

            const options = {
                chart: {
                    type: 'pie',
                    height: 350,
                },
                series: data.approvedVsUnapprovedEventsCount,
                labels: data.eventApprovalsLabels,
                colors: colors,
            };

            const chart = new ApexCharts(document.querySelector("#approvedVsUnapprovedChart"), options);
            chart.render();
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
