<div>
    <title>{{env('APP_NAME')}} - Show</title>
    <div class="row" style="margin-left:10px; width:99%; margin-top:20px;">
        <div class="col-12 col-sm-12 col-xl-12 mb-6">
            <div class="card border-0 shadow p-2">
                <div class="card-body">
                    <style>
                        .ticket-image {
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

                        .ticket-image {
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
                    <div class="m-2">
                        @if (session()->has('auth-message'))
                            <div class="alert alert-danger {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {{ session('auth-message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    <div class="m-2">
                        @if (session()->has('alert-success'))
                            <div class="alert alert-success {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {!! session('alert-success') !!}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    <div class="m-2">
                        @if (session()->has('verify-email-message'))
                            <div class="alert alert-success {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {{ session('verify-email-message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    <div class="m-2">
                        @if (session()->has('verify-email-error'))
                            <div class="alert alert-danger {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {{ session('verify-email-error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>


                    @if ($event)
                    <p class="fw-bolder">{{ $event?->title }}</p>
                    @endif

                    <div>
                        @if (session()->has('message'))
                        <div class="alert {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                    </div>
                    @if ($event)
                    <div class="row d-flex">
                        <div class="col-md-5 ticket-image">
                            <img src="/assets/img/illustrations/University-Logo-White-Vertical.png" class="img-fluid" alt="University Logo">
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1"><strong>Department:</strong> {{ $event?->dept_name }}</p>
                            <p class="text-muted mb-1"><strong>Location:</strong> {{ $event?->name }}</p>
                            <p class="text-muted mb-1"><strong>Start:</strong> {{ date('j M, Y h:i A', strtotime($event?->start)) }}</p>
                            <p class="text-muted mb-1"><strong>End:</strong> {{ date('j M, Y h:i A', strtotime($event?->end)) }}</p>
                            <p class="text-muted mb-1"><strong>No of Guests Attending:</strong> {{ $event?->no_of_attendees }}</p>
                            <p class="text-muted mb-1"><strong>Available Spots:</strong> {{ $availableSpots }}</p>
                            @if ($event->has_registration_fees == 1)
                            <p class="text-muted mb-3"><strong>Registration Fees</strong></p>
                            <table class="table table-centered table-nowrap mb-0 rounded table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="border-0 rounded-start">Category Name</th>
                                        <th class="border-0 rounded-end">Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($eventCharges as $eventCharge)
                                    <tr>
                                        <td class="border-0">
                                            <a href="#" class="d-flex align-items-center">
                                                <div><span>{{ str_replace('Events', '', $eventCharge?->category_name) }}</span></div>
                                            </a>
                                        </td>
                                        <td class="border-0">
                                            <a href="#" class="d-flex align-items-center">
                                                <div><span>{{ $eventCharge?->charges }}</span></div>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @else
                            <p class="text-muted mb-1"><strong>Registration Fees:</strong> Free</p>
                            @endif
                            <hr>
                            <h5 class="card-title">Event Purpose</h5>
                            <p class="card-text">{{ $event?->purpose }}</p>
                        </div>
                        @if ($availableSpots > 0)
                            <div class="d-flex my-3">
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-verify-email">Register</button>
                            </div>
                        @else
                            <p class="text-danger">This event is fully booked.</p>
                        @endif

                    @endif
                </div>

                <!-- Category Selection Modal -->
                <div class="modal fade" id="modal-category" tabindex="-1" role="dialog" aria-labelledby="modal-category" aria-hidden="true">
                    <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="modal-header">
                                <h4 class="modal-title" id="modal-title-notification">Select Category</h4>
                            </div>
                            <div class="modal-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Charges</th>
                                            <th>Select</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($eventCharges))
                                            @foreach($eventCharges as $eventCharge)
                                                <tr>
                                                    <td class="border-0">{{ isset($eventCharge->category_name) ? str_replace('Events', '', $eventCharge->category_name) : 'N/A' }}</td>
                                                    <td class="border-0">{{ $eventCharge->charges ?? 'N/A' }}</td>
                                                    <td class="border-0">
                                                        <button type="button" class="btn btn-primary" wire:click="selectCategory('{{ $eventCharge->category_name ?? '' }}')">Select</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="3" class="text-center">No event charges available.</td>
                                            </tr>
                                        @endif
                                    </tbody>


                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div wire:ignore.self class="modal" id="verifyEmailModal" tabindex="-1" role="dialog" aria-labelledby="verifyEmailModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="verifyEmailModalLabel">Verify Your Email</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <input type="email" wire:model="email" class="form-control" placeholder="Enter your email">
                                <button type="button" wire:click="verifyEmail" class="btn btn-primary mt-2">Verify Email</button>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- Authentication Modal -->
                <div class="modal fade" id="modal-auth" tabindex="-1" role="dialog" aria-labelledby="modal-auth" aria-hidden="true" wire:ignore.self>
                    <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                            <div class="modal-header">
                                <h4 class="modal-title" id="modal-title-auth">Authenticate</h4>
                            </div>
                            <div class="modal-body">
                                @if (session()->has('auth-message'))
                                <div class="alert alert-danger">
                                    {{ session('auth-message') }}
                                </div>
                                @endif
                                <form wire:submit.prevent="authenticate">
                                    <div class="form-group">
                                        <label for="username">Username</label>
                                        <input type="text" id="username" class="form-control" wire:model.defer="username">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password</label>
                                        <input type="password" id="password" class="form-control" wire:model.defer="password">
                                    </div>
                                    <div wire:loading>
                                        Please wait...
                                    </div>
                                    <div wire:loading.remove>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-sm btn-success text-white ms-auto">Authenticate</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
<!-- Email Verification Modal -->
<div class="modal fade" id="modal-verify-email" tabindex="-1" role="dialog" aria-labelledby="modal-verify-email" aria-hidden="true">
    <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-header">
                <h4 class="modal-title" id="modal-title-verify-email">Verify Email</h4>
            </div>
            <div class="m-2">
                @if (session()->has('verify-email-message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('verify-email-message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session()->has('verify-email-error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('verify-email-error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="sendVerificationEmail">
                    <div class="form-group">
                        <label for="verify_email">Email</label>
                        <input type="email" id="verify_email" class="form-control" wire:model.defer="verify_email">
                        @error('verify_email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div wire:loading>
                        Please wait...
                    </div>
                    <div wire:loading.remove>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-sm btn-success text-white ms-auto">Verify Email</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Registration Modal -->
<div class="modal fade" id="modal-register" tabindex="-1" role="dialog" aria-labelledby="modal-register" aria-hidden="true">
    <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="m-2">
                @if (session()->has('verify-email-message'))
                    <div class="alert alert-success {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                        {{ session('verify-email-message') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            <div class="modal-header">
                <h4 class="modal-title" id="modal-title-notification">Register for {{ $event?->title }}</h4>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="submitForm">
                    @csrf
                    <div class="row mb-3 mt-3">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" wire:model.defer="first_name"
                                @if($isStaffOrStudentEvent) readonly @endif>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" wire:model.defer="last_name"
                                @if($isStaffOrStudentEvent) readonly @endif>
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row mb-3 mt-3">
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" wire:model.defer="phone">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" wire:model.defer="email" value="{{ $email }}" readonly>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="row mb-3 mt-3">
                        <div class="col-md-6">
                            <label for="id_passport_no" class="form-label">ID/Passport No</label>
                            <input type="text" class="form-control @error('id_passport_no') is-invalid @enderror" id="id_passport_no" wire:model.defer="id_passport_no">
                            @error('id_passport_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="consent">I give my consent to be photographed during the event by the photography team.</label>
                            <input type="checkbox" class="form-check-input" id="consent" wire:model.defer="consent" checked>
                            <label class="form-check-label" for="consent">Yes</label>
                        </div>
                    </div>
                    <div wire:loading>
                        Please wait...
                    </div>
                    <div wire:loading.remove>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-sm btn-success text-white ms-auto">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('livewire:load', function () {
        // Show Verify Email Modal
        window.addEventListener('show-verify-email-modal', event => {
            $('#modal-verify-email').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#modal-verify-email').modal('show');
        });
        window.addEventListener('show-register-modal', event => {
            $('#modal-register').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#modal-register').modal('show');
        });

        window.addEventListener('refresh-page', event => {
            location.reload();
        });

        // Show Auth Modal
        window.addEventListener('show-auth-modal', event => {
            $('#modal-auth').modal('show');
        });
    });
</script>


