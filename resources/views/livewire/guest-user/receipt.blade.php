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
            <div class="row">
                <div wire:loading class="loading-skeleton col-md-6 p-3">
                    <div class="card">
                        <img src="//placebear.com/300/200" class="card-img-top mb-2" alt="...">
                        <div class="d-flex flex-column">
                            <img src="//placebear.com/300/200" class="mb-2 rounded mx-1" height="15" width="50%" alt="...">
                            <img src="//placebear.com/300/200" class="mb-2 rounded mx-1" height="15" width="50%" alt="...">
                            <img src="//placebear.com/300/200" class="mb-2 rounded mx-1" height="15" width="50%" alt="...">
                            <img src="//placebear.com/300/200" class="mb-2 rounded mx-1" height="18" width="80%" alt="...">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Search results --}}
            <div wire:loading.remove>
                @if ($searchResults)
                    <div class="row">
                        <div class="events-card col-6 p-3" style="text-decoration: none;">
                            <div class="ticket-image my-2 card overflow-hidden">
                                <img src="/assets/img/illustrations/University-Logo-White-Vertical.png" class="img-fluid" alt="Responsive image">
                            </div>
                            <span class="text-muted">Title: {{$searchResults->event->title}}</span><br/>
                            <span class="text-muted">Date: {{date('j M, Y', strtotime($searchResults->event->start)) }}</span> <br/>
                            <span class="text-muted">{{$searchResults->event->has_registration_fees ? "KES 1,000" : ""}}</span>
                        </div>
                    </div>
                    <span>Attendee</span><br>
                    <span class="text-muted">Name: {{ $searchResults->first_name." ".$searchResults->last_name }}</span> <br/>
                    <span class="text-muted">Email: {{ $searchResults->email }}</span> <br/>
                    <span class="text-muted">Phone: {{ $searchResults->phone }}</span> <br/>
                    <span class="text-muted">VIP: {{ $searchResults->is_vip ? "Yes" : "No" }}</span> <br/><br>

                    @isset($searchResults->payment)                        
                    <span>Payment</span><br>
                    <span class="text-muted">Receipt: {{ $searchResults->payment->ulid }}</span> <br/>
                    <span class="text-muted">Amount: {{ number_format($searchResults->payment->amount, 2) }}</span> <br/>
                    <span class="text-muted">Date: {{date('j M, Y H:i', strtotime($searchResults->payment->created_at)) }}</span> <br/>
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
