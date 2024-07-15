<div>
    <title>{{env('APP_NAME')}} - Registration</title>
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
                        .paid {
                            background-color: rgba(155, 89, 182,0.2);
                            color: rgb(155, 89, 182);
                        }
                        .free {
                            background-color: rgba(39, 174, 96, 0.2);
                            color: rgb(39, 174, 96);
                        }
                        .category {
                            background-color: rgba(53, 79, 158, 0.2);
                            color: rgb(53, 79, 158);
                            cursor: pointer;
                        }
                        .category-container{
                            scrollbar-width: thin; /* Firefox */
                            overscroll-behavior: none;
                        }
                        ::-webkit-scrollbar {
                        width: 15px;
                        }

                        ::-webkit-scrollbar-thumb {
                        background-color: lightgray;
                        border-radius: 4px;
                        }
                        ::-webkit-scrollbar-thumb:hover {
                        background-color: #b0b0b0;
                        }
                        /* For Firefox */
                        * {
                        scrollbar-color: lightgray transparent;
                        }
                    </style>
                    <p class="fw-bolder">Categories</p>
                    <div class="d-flex justify-content-start align-items-center gap-2 overflow-scroll category-container">
                        @foreach ($categories as $category)
                            <span class="status-color category" wire:click="selectCategory({{ $category->id }})">
                                {{$category->name}}
                                @if ($selectedCategory === $category->id)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg" viewBox="0 0 16 16">
                                        <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/>
                                    </svg>
                                @endif
                            </span>
                        @endforeach
                    </div>
                    <p class="fw-bolder">Events</p>
                    <form wire:submit.prevent="filterEvents">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Search..." wire:model.debounce.800ms="searchQuery">
                        </div>
                    </form>
                    <div class="row">
                        @for ($i = 0; $i < 4; $i++)
                            <div wire:loading class="loading-skeleton col-12 col-sm-6 col-md-4 col-lg-3 mb-4 p-3">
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
                        @endfor
                    </div>
                    <div wire:loading.remove>
                        <div class="row mb-3">
                            @foreach ($events as $event)
                                <a class="events-card col-12 col-sm-6 col-md-4 col-lg-3 mb-4 p-3" style="text-decoration: none;" href="{{route('guest.events.show', $event->id)}}">
                                    <div class="ticket-image my-2 card overflow-hidden">
                                        <img src="/assets/img/illustrations/University-Logo-White-Vertical.png" class="img-fluid" alt="Responsive image">
                                    </div>
                                    <span class="font-weight-bold text-primary">{{$event->title}}</span> <br/>
                                    <span class="text-muted">{{$event->name}}</span><br/>
                                    <span class="text-muted">{{date('j M, Y', strtotime($event->start)) }}</span> <br/>
                                    @if ($event->availableSpots > 0)
                                        <span class="status-color {{$event->has_registration_fees ? "paid" : "free" }}">{{$event->has_registration_fees ? "Has Charges" : "Open" }}</span><br>
                                    @else
                                        <span class="status-color" style="background-color:rgb(250, 220, 220); color:red ">Fully Booked</span><br>
                                    @endif
                                </a>
                            @endforeach

                            @if($events->count()==0)
                                <p class="my-3">No events found.</p>
                            @endif
                        </div>
                        {{ $events->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
