<div>
    <title>{{ env('APP_NAME') }} - Events Guest Lists</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ env('APP_NAME') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Events Guest Lists</li>
                <li class="breadcrumb-item active" aria-current="page">View Events Guest Lists</li>
            </ol>
        </nav>

        <div class="col-2" style="float: right; margin-right: 65px;">
            <select id="yearFilter" class="form-select" wire:model="filterYear" wire:change="filterByYear">
                <option value="">All Years</option>
                @foreach($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>

        <div>
            @if (session()->has('message'))
                <div class="alert {{ session('alert-class') }}">
                    {{ session('message') }}
                </div>
            @endif
        </div>
        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4" style="margin-left: 15px">Event Guests</h1>
                <p class="mb-0" style="margin-left: 15px">View Guests for events</p>
            </div>
            <div class="card border-0 shadow w-100" style="margin-left: 15px;">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="guests" class="table table-centered table-nowrap mb-0 rounded table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th class="border-0 rounded-start">#</th>
                                    <th class="border-0">Event Name</th>
                                    <th class="border-0">No of Guests</th>
                                    <th class="border-0">Event Description</th>
                                    <th class="text text-success">Start Date/Time</th>
                                    <th class="text text-danger">End Date/Time</th>
                                    <th class="border-0">Export</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($events as $event)
                                    @if($event->guests->isNotEmpty())
                                        <tr>
                                            <td class="border-0">{{ $loop->iteration }}</td>
                                            <td class="border-0">{{ $event->title ?? 'Unknown Event' }}</td>
                                            <td class="border-0">{{ $event->no_of_attendees ?? 0 }}</td>
                                            <td class="border-0">{{ \Illuminate\Support\Str::limit($event->purpose, 15, '...') }}</td>
                                            <td class="text text-success">{{ \Carbon\Carbon::parse($event->start)->format('jS M Y H:i A') }}</td>
                                            <td class="text text-danger">{{ \Carbon\Carbon::parse($event->end)->format('jS M Y H:i A') }}</td>

                                            @if($event->user_id === Auth::user()->id || Auth::user()->hasRole('HoD') || Auth::user()->hasRole('Security') || Auth::user()->hasRole('Admin'))
                                                <td class="border-0">
                                                    <button wire:click="exportGuests({{ $event->id }})" class="btn btn-sm btn-success">Export Guest List</button>
                                                </td>
                                            @endif
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $("#guests").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#guests_wrapper .col-md-6:eq(0)');
</script>
