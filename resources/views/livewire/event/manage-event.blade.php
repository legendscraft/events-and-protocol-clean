<div>
    <title>{{env('APP_NAME')}} - Event Management</title>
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
                <li class="breadcrumb-item active" aria-current="page">Event Management</li>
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
            <div class="mb-2 mb-lg-0">
                <h1 class="h4 text-danger">Finalize your event creation</h1>
                @foreach($event  as $evnt)
                    <h2 class="h4 text-gray-500">Event Name: <span class="text-info">{{$evnt->title}}</span></h2>
                    <h3 class="h4 text-gray-500">Total Participants: <span class="text-info">{{$evnt->no_of_attendees}}</span></h3>
                @endforeach
            </div>
            <div>
                <a href="{{route('dashboard')}}" class="btn btn-danger d-inline-flex align-items-center">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    &nbsp;Home
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-9 bg-transparent border-0">
                    <div class="card-header bg-gray-50">
                        <h4>Facilitator Items</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered">
                            <th>#</th>
                            <th>Facilitator</th>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Action</th>
                            <tbody>
                            @php $count = 0; @endphp
                                @foreach($this->facilitators as $facilitator)
                                @if(is_object($facilitator)) {{-- Check if $facilitator is an object --}}
                                    <tr>
                                        <td>{{ ++$count }}</td>
                                        <td>{{ $facilitator->name }}</td>
                                        <td>{{ $facilitator->item_name }}</td>
                                        <td>
                                            <input class="form-control border-warning" type="number" wire:model.defer="requestedUnits.{{ $facilitator->item_id }}" placeholder="Your quantity requested">
                                            @error("requestedUnits.$facilitator->item_id") <span class="text-danger">{{ $message }}</span> @enderror
                                        </td>
                                        <td>
                                            <button class="btn btn-mb btn-info text-white" wire:click.prevent="storeFacilitatorItems('{{ $facilitator->item_id }}')">
                                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                Add
                                            </button>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card col-md-3 border-2 border-gray-100 shadow-lg">
                    <div class="card-header bg-gray-50">
                        <h4>Upload Guest List</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 text-center">
                            <button class="btn btn-gray-300" wire:click="downloadGuestListTemplate">
                                <i class="fa fa-download" aria-hidden="true"></i>
                                Download Template
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div><br>
    <div class="mb-3 text-center">
        <button class="btn btn-primary" wire:click="submitData">Submit</button>
    </div>
</div>
<script>
    $("#facilitators").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#facilitators_wrapper .col-md-6:eq(0)');
</script>


