<div>
    <title>{{env('APP_NAME')}} - Create Facilitator Item Charge</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Facilitator Item Charge</li>
                <li class="breadcrumb-item active" aria-current="page">Create Facilitator Item Charge</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4" style="margin-left: 15px">Facilitator Item Charge</h1>
                <p class="mb-0" style="margin-left: 15px">Create a Facilitator Item Charge</p>
            </div>
            <div>
                <a href="{{route('facilitator-item-charge')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Facilitator Item Charge
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:10px;">
        <div class="col-12 col-sm-12 col-xl-12 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <form wire:submit.prevent="submit" autocomplete="off">
                            <div class="form-group">
                                <label for="facilitator_id">Select Facilitator *</label>
                                <select class="form-control" id="facilitator_id" wire:model="facilitator_id">
                                    <option value="">Select Facilitator</option>
                                    @foreach($facilitators as $facilitator)
                                        <option value="{{ $facilitator->id }}">{{ $facilitator->name }} ({{ $facilitator->department->dept_name}})</option>
                                    @endforeach
                                </select>
                                @error('facilitator_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="facilitator_item_id">Select Facilitator Item *</label>
                                <select class="form-control" id="facilitator_item_id" wire:model="facilitator_item_id">
                                    <option value="">Select Facilitator Item</option>
                                    @foreach($facilitator_items as $facilitator_item)
                                        <option value="{{ $facilitator_item->id }}">{{ $facilitator_item->name }}</option>
                                    @endforeach
                                </select>
                                @error('facilitator_item_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="active">Select Event Type *</label>
                                <select class="form-control" id="event_type" wire:model="event_type_id">
                                    <option value="">Select Event Type</option>
                                    @if($event_types)
                                        @foreach($event_types as $et)
                                            <option value="{{$et->id}}">{{ $et->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('event_type') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="charges">Facilitator Item Charge (KSh) *</label>
                                <input type="number" class="form-control" id="charges" placeholder="E.g Ksh 10000" wire:model="charges">
                                @error('charges') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="active">Status *</label>
                                <select class="form-control" id="status" wire:model="active">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-info">Save Facilitator Item Charge</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<script>

</script>
