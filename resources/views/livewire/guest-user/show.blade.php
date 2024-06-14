<div>
    <title>{{env('APP_NAME')}} - Show</title>
    <div class="row" style="margin-left:10px; width:99%; margin-top:20px;">
        <div class="col-12 col-sm-12 col-xl-12 mb-6">
            <div class="card border-0 shadow p-2">
                <div class="card-body">
                <style>
                    .ticket-image{
                    height: 80% !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    overflow: hidden;
                    }
                    .ticket-image img {
                        display: block !important;
                        width: 100% !important;
                        height: 100% !important;
                        object-fit: cover !important;
                        transition: transform 0.3s ease;
                    }
                    .ticket-image{
                        height: 200px;
                        overflow: hidden;
                        }
                    .ticket-image img {
                        transition: transform 0.3s ease;
                        }
                    .ticket-image:hover img {
                        transform: scale(1.1);
                        cursor: pointer;
                        }
                </style>
                <p class="fw-bolder">{{$event->title}}</p>
                <div>
                    @if (session()->has('message'))
                        <div class="alert {{session('alert-class')}} alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
                <div class="row mb-4">
                    <div class="events-card col-12 col-md-6 p-3" style="text-decoration: none;">
                        <div class="card overflow-hidden mb-3">
                            <img src="/assets/img/illustrations/University-Logo-White-Vertical.png" class="img-fluid" alt="University Logo">
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-1"><strong>Department:</strong> {{$event->dept_name}}</p>
                            <p class="text-muted mb-1"><strong>Venue:</strong> {{$event->name}}</p>
                            <p class="text-muted mb-1"><strong>Start:</strong> {{date('j M, Y h:i A', strtotime($event->start)) }}</p>
                            <p class="text-muted mb-1"><strong>End:</strong> {{date('j M, Y h:i A', strtotime($event->end)) }}</p>
                            @if($event->has_registration_fees == 1)
                            <p class="text-muted mb-3"><strong>Registration Fees</strong></p>
                            <table class="table table-centered table-nowrap mb-0 rounded table-hover">
                                <thead class="thead-light">
                                <tr>
                                    <th class="border-0 rounded-start">Category Name</th>
                                    <th class="border-0 rounded-end">Charges</th>
                                </tr>
                                </thead>
                                <tbody>
                                <!-- Item -->
                                @php
                                    $count = 0;
                                @endphp
                                @foreach($eventCharges as $eventCharge)
                                    <tr>
                                        <td class="border-0">
                                            <a href="#" class="d-flex align-items-center">
                                                <div><span>{{ str_replace('Events','',$eventCharge->category_name)}}</span></div>
                                            </a>
                                        </td>
                                        <td class="border-0">
                                            <a href="#" class="d-flex align-items-center">
                                                <div><span>{{ $eventCharge->charges}}</span></div>
                                            </a>
                                        </td>
                                    </tr>
                                    <!-- End of Item -->
                                @endforeach
                                </tbody>
                            </table>
                            @else
                            <p class="text-muted mb-1"><strong>Registration Fees:</strong> Free</p>
                            @endif
                            <hr>
                            <h5 class="card-title">Event Purpose</h5>
                            <p class="card-text">{{$event->purpose}}</p>
                        </div>
                    </div>
                </div>
                <div class="d-flex my-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-register">Register</button>
                </div>
            </div>
        </div>
        <div class="modal fade" id="modal-register" tabindex="-1" role="dialog" aria-labelledby="modal-register" aria-hidden="true">
            <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-header">
                        <h4 class="modal-title" id="modal-title-notification">Register for {{$event->title}}</h4>
                    </div>
                    <div class="modal-body">
                        <form wire:submit.prevent="submitForm">
                            @csrf
                            <div class="row mb-3 mt-3">
                                <div class="col-md-6 mb-1">
                                    <div class="form-group">
                                        <label>First Name *</label>
                                        <input class="form-control" id="first_name" wire:model.defer="first_name" type="text" placeholder="First Name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <div class="form-group">
                                        <label>Last Name *</label>
                                        <input class="form-control" id="last_name" wire:model.defer="last_name" type="text" placeholder="Last Name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <div class="form-group">
                                        <label>Phone Number *</label>
                                        <input class="form-control" id="phone" wire:model.defer="phone" type="tel" placeholder="Phone Number" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <div class="form-group">
                                        <label>Email *</label>
                                        <input class="form-control" id="email" wire:model.defer="email" type="email" placeholder="Email" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <div class="form-group">
                                        <label>Passport/National ID *</label>
                                        <input class="form-control" id="id_passport_no" wire:model.defer="id_passport_no" type="text" placeholder="ID/Passport No" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <div class="form-group">
                                        <label for="consent">I give my consent to be photographed during the event by the photography team.</label>
                                            <input type="checkbox" class="form-check-input" id="consent" wire:model.defer="consent" checked>
                                            <label class="form-check-label" for="consent">Yes</label>
                                    </div>
                                </div>
                            </div>
                            <div wire:loading>
                                Please wait...
                            </div>
                            <div wire:loading.remove>
                                <div class="modal-footer">
                                    <div class="d-flex justify-content-between gap-3">
                                        <button type="button" class="btn btn-sm btn-danger text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-sm btn-success text-white ms-auto">Register</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
