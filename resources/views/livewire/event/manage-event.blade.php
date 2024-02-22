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
                            </path></svg>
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
            <div class="mb-3 mb-lg-0">
                <h1 class="h4">Event Management</h1>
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
        <div class="card-body">
            @foreach($event  as $evnt)
                <h2>Name: {{$evnt->title}}</h2>
                <h3 class="text-info">Participants: {{$evnt->no_of_attendees}}</h3>
            @endforeach
            <div class="row">
                <div class="card col-md-5">
                    <div class="card-header bg-gray-50">
                        <h1>ICTS</h1>
                        {{--<button class="btn btn-gray-200">Add Item</button>--}}
                        <button class="btn btn-info d-inline-flex align-items-center me-2" id="displayModalBtn" data-toggle="modal" data-target="#notification-modal">
                            Add Item
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered">
                            <th>
                                Item
                            </th>
                            <th>
                                Quantity
                            </th>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="card col-md-6">
                    <div class="card-header bg-gray-50">
                        <h1>Cafeteria</h1>
                        <button class="btn btn-gray-200">Add Item</button>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered">
                            <th>
                                Item
                            </th>
                            <th>
                                Quantity
                            </th>
                            <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>


                    <!-- Notification Modal Content -->
                    <div class="modal fade" id="notification-modal" tabindex="-1" role="dialog" aria-labelledby="notification-modal" aria-hidden="true">
                        <div class="modal-dialog modal-info modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content booking-instruction-modal-custom" style="background-color: #354f9e!important;">
                                {{--<div class="modal-content booking-instruction-modal-custom" >--}}
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header">
                                    <h4 class="modal-title text-gray-200" id="modal-title-notification">Add Item</h4>
                                </div>
                                <div class="modal-body text-white">
                                    <div class="py-3">
                                        <div class="col-md-6 mb-1">
                                            <label for="venue">ICTS Items</label>
                                            <select class="form-control" id="venue" {{--wire:model="venue"--}}>
                                                <option selected value="">Select...</option>
                                                <option selected value="">Projector</option>
                                                <option selected value="">Microphone</option>
                                                <option selected value="">TV</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-1">
                                            <label for="venue">Quantity</label>
                                            <input class="form-control" id="qtny" type="number">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-danger text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $("#facilitators").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#facilitators_wrapper .col-md-6:eq(0)');
</script>
