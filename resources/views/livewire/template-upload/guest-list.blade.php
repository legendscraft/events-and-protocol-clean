<div>
    <title>{{ env('APP_NAME') }} - Guest Lists</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Guest Lists</li>
                <li class="breadcrumb-item active" aria-current="page">View Guest Lists</li>
            </ol>
        </nav>

        <div class="col-2" style="float: right; margin-right: 65px;">
{{--            <label for="yearFilter" class="form-label">Filter</label>--}}
            <select id="yearFilter" class="form-select">
                <option value="">All Years</option>
                @foreach($years as $year)
                    <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>


        <div>
            @if (session()->has('message'))
                <div class="alert {{session('alert-class')}}">
                    {{ session('message') }}
                </div>
            @endif
        </div>
        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4" style="margin-left: 15px">Guests</h1>
                <p class="mb-0" style="margin-left: 15px">View Guests for events</p>
            </div>
            <div class="card border-0 shadow w-100" style="margin-left:15px;">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="guests" class="table table-centered table-nowrap mb-0 rounded table-hover">
                            <thead class="thead-light">
                            <tr>
                                <th class="border-0 rounded-start">#</th>
                                <th class="border-0">Last Name</th>
                                <th class="border-0">First Name</th>
                                <th class="border-0">Phone Number</th>
                                <th class="border-0">Email</th>
                                <th class="border-0">Is VIP</th>
                                <th class="border-0">ID/Passport No</th>
                                <th class="border-0">Guest Type</th>
                                <th class="border-0">Event Name</th>
                                <th class="border-0">Created At</th>
                                <th class="border-0">Updated At</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php
                                $count = 0;
                            @endphp
                            @foreach($guests as $guest)
                                <tr>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{++$count}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{ $guest-> last_name}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{$guest->first_name}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{$guest->phone}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{$guest->email}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{ $guest->is_vip == 1 ? 'Yes' : 'No'}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{$guest->id_passport_no}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div>
                                                @if(strtoupper($guest->type) == 'STAFF')
                                                    <span class="badge" style="background-color: #f3c78e; font-size: 1.1em;">{{ $guest->type }}</span>
                                                @elseif(strtoupper($guest->type) == 'STUDENT')
                                                    <span class="badge" style="background-color: #4786de; font-size: 1em;">{{ $guest->type }}</span>
                                                @elseif(strtoupper($guest->type) == 'EXTERNAL')
                                                    <span class="badge" style="background-color: #c1c7cf; font-size: 1em;">{{ $guest->type }}</span>
                                                @endif
                                            </div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center"><div><span class="h6">
                                                    @if($guest->event)
                                                        {{ $guest->event->title }}
                                                    @else
                                                        Unknown Event
                                                    @endif
                                                </span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{date('jS M Y H:i',strtotime( $guest->created_at))}}</span></div>
                                        </a>
                                    </td>
                                    <td class="border-0">
                                        <a href="#" class="d-flex align-items-center">
                                            <div><span class="h6">{{date('jS M Y H:i',strtotime(  $guest->updated_at))}}</span></div>
                                        </a>
                                    </td>
                                </tr>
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
