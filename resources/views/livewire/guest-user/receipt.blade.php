<div>
    <title>{{env('APP_NAME')}} - Receipt</title>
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
                    .status-color{
                    display: inline-block;
                    padding: 5px !important;
                    font-size: 80% !important;
                    margin-top: 5px !important;
                    margin-bottom: 10px !important;
                    font-weight:600 !important;
                    width: 100%;
                    text-align: center;
                    white-space: nowrap;
                    vertical-align: middle;
                    border-radius: 10px;
                    }
                    .pending {
                        background-color: rgba(241, 196, 15, 0.2);
                        color: rgb(241, 196, 15);
                    }
                    .cancelled, .failed {
                        background-color: rgba(231, 76, 60, 0.2);
                        color: rgb(231, 76, 60);
                    }
                    .successful {
                        background-color: rgba(39, 174, 96, 0.2);
                        color: rgb(39, 174, 96);
                    }
                    %loading-skeleton {
                        color: transparent;
                        appearance: none;
                        -webkit-appearance: none;
                        background-color: #eee;
                        border-color: #eee;
                            &::placeholder {
                                color: transparent;
                            }
                        }
                        @keyframes loading-skeleton {
                            from {
                                opacity: .4;
                            }
                            to {
                                opacity: 1;
                            }
                        }
                        .loading-skeleton {
                        pointer-events: none;
                        animation: loading-skeleton 1s infinite alternate;
                            img {
                                filter: grayscale(100) contrast(0%) brightness(1.8);
                            }
                        }
                </style>
                @error('receiptNo')
                    <div class="alert alert-danger">
                        <span class="text-danger">Please type the receipt number first.</span>
                    </div>
                @enderror
                <p class="fw-bolder">Search for your receipt here.</p>
                <form wire:submit.prevent="search">
                    <div class="form-group col-md-6">
                        <input type="text" class="form-control" placeholder="Receipt Number" wire:model.defer="receiptNo">
                    </div>

                    <div class="d-flex my-3">
                        <button class="btn btn-primary" type="submit">Get Receipt</button>
                    </div>
                </form>

                {{-- Search Results --}}
                @if($receiptNo)
                    <div class="row">
                        <div wire:loading class="loading-skeleton col-md-6 p-3">
                            <div class="card">
                                <div class="card-img-top mb-2" style="height: 200px; background-color: #eee;"></div>
                                <div class="d-flex flex-column">
                                    <div class="mb-2 rounded mx-1" style="height: 15px; width: 50%; background-color: #eee;"></div>
                                    <div class="mb-2 rounded mx-1" style="height: 15px; width: 50%; background-color: #eee;"></div>
                                    <div class="mb-2 rounded mx-1" style="height: 15px; width: 50%; background-color: #eee;"></div>
                                    <div class="mb-2 rounded mx-1" style="height: 18px; width: 80%; background-color: #eee;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Search results --}}
                <div wire:loading.remove>
                    @if ($searchResults)
                        <div class="row">
                            <div class="col-12 col-md-6 mb-4">
                                <div class="card shadow-sm">
                                    <div class="ticket-image my-2 card overflow-hidden">
                                        <img src="/assets/img/illustrations/University-Logo-White-Vertical.png" class="img-fluid" alt="Responsive image">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $searchResults->event->title }}</h5>
                                        <p class="card-text text-muted">
                                            <strong>Start:</strong> {{ date('j M, Y H:i', strtotime($searchResults->event->start)) }}<br>
                                            <strong>End:</strong> {{ date('j M, Y H:i', strtotime($searchResults->event->end)) }}<br>
                                            <strong>Fee:</strong> {{ $searchResults->event->has_registration_fees ? "KES 1,000" : "Free" }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 border rounded">
                            <span><strong>Attendee</strong></span><br>
                            <span class="text-muted mb-1"><strong>Name:</strong> {{ $searchResults->first_name." ".$searchResults->last_name }}</span> <br/>
                            <span class="text-muted mb-1"><strong>Email:</strong> {{ $searchResults->email }}</span> <br/>
                            <span class="text-muted mb-1"><strong>Phone:</strong> {{ $searchResults->phone }}</span> <br/>
                            <span class="text-muted mb-1"><strong>VIP:</strong> {{ $searchResults->is_vip ? "Yes" : "No" }}</span> <br/><br>
                        </div><br><br>
                        @isset($searchResults->payments)
                            @if ($searchResults->payments->count()>0)
                            <span><strong>Payments</strong></span><br>
                            @endif
                            @foreach ($searchResults->payments as $payment)
                                <div class="p-3 border rounded mb-3">
                                    <span class="text-muted mb-1"><strong>Receipt:</strong> {{ $payment->reference_code ?? $payment->ulid }}</span> <br/>
                                    <span class="text-muted mb-1"><strong>Amount:</strong> {{ number_format($payment->amount, 2) }}</span> <br/>
                                    <span class="text-muted mb-1"><strong>Date:</strong> {{date('j M, Y H:i', strtotime($payment->created_at)) }}</span> <br/>
                                    <span class="status-color {{$payment->status}} text-capitalize">{{ $payment->status}}</span><br/>
                                </div>
                            @endforeach
                        @endisset
                    @else
                        @if ($receiptNo!="")
                            <p>Receipt entered not found.</p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
