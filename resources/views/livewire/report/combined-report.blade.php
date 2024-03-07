<div>
    {{-- <div class="col-md-4 mb-4" >
        <select wire:model="selectedYear" id="selectedYear" name="selectedYear" class="form-control">
            @for ($year = $currentYear; $year >= ($currentYear - 10); $year--)
                <option value="{{ $year }}">{{ $year }}</option>
            @endfor
        </select>
    </div> --}}
    <div class="col-2" style="float: right; margin-right: 20px;">
        {{--            <label for="yearFilter" class="form-label">Filter</label>--}}
        <select wire:model="selectedYear" id="selectedYear" name="selectedYear" class="form-control">
                   <label for="yearFilter" class="form-label">Filter</label>

            @for ($year = $currentYear; $year >= ($currentYear - 10); $year--)
                <option value="{{ $year }}">{{ $year }}</option>
            @endfor
        </select>
    </div><br><br>
    <div class="row" style="margin-left:10px;">
        <div class="col-md-4 mb-4" style="width:33%">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-calendar-check"></i> Total Events Held</h5>
                    <p class="card-text h2">{{ $eventCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4" style="width:33%">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-users"></i> Total Guests Hosted</h5>
                    <p class="card-text h2">{{ $totalGuests }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4" style="width:33%">
            <div class="card border-0 shadow">
                <diav class="card-body">
                    <h5 class="card-title text-primary"><i class="fas fa-user-circle"></i> Current Active Users</h5>
                    <p class="card-text h2">{{ $activeUsers }}</p>
                </diav>
            </div>
        </div>

        <div class="col-md-6 mb-6" style="width:49.5%">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-primary">Events per Department</h5>
                    <div class="mb-6">
                        <livewire:report.event-department />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-6" style="width:49.5%">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-primary">Events per Venue</h5>
                    <div class="mb-6">
                        <livewire:report.event-venue />
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-6" style="width:49.5%">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title text-primary">Internal & External events</h5>
                    <div class="mb-4">
                        <livewire:report.event-location />
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

