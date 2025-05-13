<div>
    <title>{{env('APP_NAME')}} - Create User</title>
    <div>
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
            <div>
                <button class="btn btn-gray-800 d-inline-flex align-items-center me-2 dropdown-toggle profile-action-btn-custom" style="margin-left:20px;" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <svg class="icon icon-xs me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    What would you like to do?
                </button>
                <div class="dropdown-menu dashboard-dropdown dropdown-menu-start mt-2 py-1">
                    {{-- <div role="separator" class="dropdown-divider my-1"></div> --}}
                    <a class="dropdown-item d-flex align-items-center" href="{{route('profile')}}">
                        <svg class="dropdown-icon text-gray-400 me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path></svg>
                        Manage Profile
                    </a>
                </div>
            </div>
            <div>
                <a href="{{route('users')}}" class="btn btn-warning d-inline-flex align-items-center" style="margin-right:20px;">
                    <i class="fa fa-users mx-1"></i>
                    View Users
                </a>
            </div>
        </div>
        @if (session()->has('message'))
            <div class="alert {{session('alert-class')}}">
                {{ session('message') }}
            </div>
        @endif
        <form wire:submit.prevent="submit" autocomplete="off">
            <div class="row" style="margin-left:10px; width:99%">
                <div class="col-12 col-xl-8">
                    <div class="card card-body border-0 shadow mb-4">
                        <h2 class="h5 mb-4">General information</h2>
                        {{--<form wire:submit.prevent="submit" autocomplete="off">--}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="last_name">Last Name *</label>
                                    <input type="text" class="form-control" id="last_name" placeholder="E.g. Juma" wire:model="last_name">
                                    @error('last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="other_names">Other Names *</label>
                                    <input type="text" class="form-control" id="other_names" placeholder="E.g. Jane Doe" wire:model="other_names">
                                    @error('other_names') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" class="form-control" id="email" placeholder="E.g. janedoe@company.com" wire:model="email">
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="username">Username *</label>
                                    <input type="text" class="form-control" id="username" placeholder="E.g. Staff Username, Student Number or Email for Other Users" wire:model="username">
                                    @error('username') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3">
                                <label class="my-1 me-2" for="group">Gender *</label>
                                <select class="form-select" id="gender" aria-label="Gender" wire:model="gender">
                                    <option selected value="">Choose...</option>
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                    <option value="Other">Other</option>
                                </select>
                                @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="my-1 me-2" for="user_type">User Type *</label>
                                <select class="form-select" id="user_type" aria-label="User Type" wire:model="user_type">
                                    <option selected value="">Choose...</option>
                                    <option value="1">Staff</option>
                                    <option value="2">Student</option>
                                    <option value="3">Other</option>
                                </select>
                                @error('user_type') <span class="text-danger float-right">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3">
                                <label class="my-1 me-2" for="group">Department *</label>
                                <select class="form-select mt-1 custom-select" id="department" aria-label="Department" wire:model="department">
                                    <option selected value="">Choose...</option>
                                    @foreach($this->departments as $department)
                                        <option value="{{$department->id}}">{{$department->dept_abbr.' ('.$department->dept_name.')'}}</option>
                                    @endforeach
                                </select>
                                @error('department') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div style="display: none;">
                            <h2 class="h5 my-4">Address & Contact Information</h2>
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <input type="text" class="form-control" id="address" placeholder="Enter home address" wire:model="address">
                                        @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group">
                                        <label for="number">Phone Number</label>
                                        <input type="text" class="form-control" id="number" placeholder="Enter phone number" wire:model="number">
                                        @error('number') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" class="form-control" id="city" placeholder="City" wire:model="city">
                                        @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="ZIP">Postal Code / ZIP</label>
                                        <input type="text" class="form-control" id="ZIP" placeholder="Postal Code" wire:model="ZIP">
                                        @error('ZIP') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{--<div class="mt-3">
                            <button type="submit" class="btn btn-info mt-2 animate-up-2">Create User</button>
                        </div>--}}
                        {{--</form>--}}
                    </div>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="card shadow border-0 p-0">
                                <div class="card-body pb-5">
                                    <div class="text-center">
                                        <h4 class="h3">
                                            Roles & Groups
                                        </h4>
                                        <h5 class="fw-normal">Assign System Role / Group</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 col-xl-4 p-4">
                                            <h4 class="h5">Select Role</h4>
                                            @foreach($roles as $role)
                                                <div class="form-check">
                                                    <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="{{$role->id}}">
                                                    <label class="form-check-label" for="rolesRadios">
                                                        <span class="mr-3">{{$role->name}}</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        {{--<div class="col-6 col-xl-8 p-4">
                                            <div @if ($selected_role == 4 || $selected_role == 5) style="display: block" @else style="display: none" @endif>
                                                <h4 class="h5">Select Group</h4>
                                                <div class="form-group">
                                                    <label class="form-label"></label>
                                                    <select class="form-control" id="group" wire:model="group">
                                                        <option selected value="">Select...</option>
                                                        @foreach($groups as $group)
                                                            <option selected value="{{$group->id}}">{{$group->group_name}}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('group') <span class="text-danger">{{ $message }}</span> @enderror
                                                </div>
                                                <div class="note-help-block pt-2">
                                                    <div class="alert alert-info" role="alert">
                                                    <span class="text-sm text-info">
                                                        Groups only apply to users with either the <strong>GroupHoD</strong> or the <strong>CaseAdmin</strong> Role
                                                    </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>--}}
                                        <div class="row">
                                            <div class="col-12 col-xl-12 p-2">
                                                @error('selected_role')
                                                <div class="alert alert-danger" role="alert">
                                                    <span class="text-danger">{{ $message }}</span>
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="mt-3">
                                                <button type="submit" class="btn btn-info mt-2 animate-up-2">Create User</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="/assets/plugins/customselect/js/jquery-customselect.js"></script>

<script>
    document.addEventListener('livewire:load', function () {
        // Initialize custom select plugin
        $('#department').customselect();

        // Update Livewire when the value changes
        $('#department').on('change', function () {
            let selectedValue = $(this).val();
            @this.set('department', selectedValue);
        });

        // Reinitialize on Livewire updates
        Livewire.hook('message.processed', () => {
            $('#department').customselect();
        });
    });
</script>
