<main>
    <link rel="stylesheet" href="/assets/plugins/customselect/css/jquery-customselect.css">
    <div>
        <title>{{env('APP_NAME')}} - Edit Event Requester Department </title>
        <div class="py-4">
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                    <li class="breadcrumb-item">
                        <a href="#">
                            <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </a>
                    </li>
                    <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Event Requester Department</li>
                    <li class="breadcrumb-item active" aria-current="page">Show Department Requester</li>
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
                    <h1 class="h4" style="margin-left: 15px">Event Requester Department</h1>
                    <p class="mb-0" style="margin-left: 15px">
                        Edit Requester’s Department
    {{--                    <span class="text-info">{{$this->approver->approval_level_id}}</span>--}}
                    </p>
                </div>
                <div>
                    <a href="{{route('event-requester-department')}}" class="btn btn-warning d-inline-flex align-items-center">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                        &nbsp;View Department Requesters
                    </a>
                </div>
            </div>
        </div>

        <div class="row" style="margin-left:10px;">
            <div class="col-12 col-sm-12 col-xl-12 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <div class="row d-block d-xl-flex align-items-center">
                            <form wire:submit.prevent="update" autocomplete="off">

                                <div class="form-group mt-2" wire:ignore>
                                    <label for="name">Event Requester name</label>
                                    <select wire:model="user_id" class="form-control custom-select" id="user_id">
                                        <option value="">Select a User</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->other_names }}</option>
                                        @endforeach
                                    </select>
                                    @error('user_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group mt-2" wire:ignore>
                                    <label for="description">Request Department</label>
                                    <select wire:model="department_id" class="form-control custom-select" id="department_id">
                                        <option value="">Select a Department</option>
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}">{{ $department->dept_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('department_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="active">Status</label>
                                    <select class="form-control" id="status" wire:model="active">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-danger" wire:click="update">Edit Requester’s Department</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>
    <script>
        document.addEventListener('livewire:load', function () {
            // Initialize custom select plugin
            $('#user_id').customselect();

            // Update Livewire when the value changes
            $('#user_id').on('change', function () {
                let selectedValue = $(this).val();
                @this.set('user_id', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#user_id').customselect();
            });
        });
    </script>
    <script>
        document.addEventListener('livewire:load', function () {
            // Initialize custom select plugin
            $('#department_id').customselect();

            // Update Livewire when the value changes
            $('#department_id').on('change', function () {
                let selectedValue = $(this).val();
                @this.set('department_id', selectedValue);
            });

            // Reinitialize on Livewire updates
            Livewire.hook('message.processed', () => {
                $('#department_id').customselect();
            });
        });
    </script>
</main>
