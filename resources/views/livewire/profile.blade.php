<title>{{env('APP_NAME')}} - Profile ({{$this->user->username}})</title>
<div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
        <div>
            @if (Auth::user()->hasRole('Admin'))
                <button class="btn btn-secondary me-2 dropdown-toggle" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="fas fa-plus me-1"></span>Add User
                </button>
            @endif
        </div>
        <div>
            <a href="{{route('dashboard')}}">
                <button type="button" class="btn btn-info d-inline-flex align-items-center me-2">
                    <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-xl-8">
            @if($showSavedAlert)
            <div class="alert alert-success" role="alert">
                Saved!
            </div>
            @endif
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">General information</h2>
                <form wire:submit.prevent="save" action="#" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="first_name">Last Name</label>
                                <span class="text-gray-700 form-control shadow border-0">
                                    {{$this->user->last_name}}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="last_name">Other Names</label>
                                <span class="text-gray-700 form-control shadow border-0">
                                    {{$this->user->other_names}}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div role="separator" class="dropdown-divider border-2 border-warning"></div>
                    <div class="row align-items-center">
                        <div class="col-md-4 mb-3">
                            <div class="form-group">
                                <label for="email">Email</label>
                                <span class="text-gray-700 form-control shadow border-0">
                                    {{$this->user->email}}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="gender">Gender</label>
                            <span class="text-gray-700 form-control shadow border-0">
                                {{$this->user->gender}}
                            </span>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="gender">Username</label>
                            <span class="text-danger form-control shadow border-0 font-weight-bold">
                                {{$this->user->username}}
                            </span>
                        </div>
                    </div>
                    <div role="separator" class="dropdown-divider border-2 border-warning"></div>
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="email">Status</label>
                                @if($this->user->active)
                                    <span class="text-success form-control shadow border-0">
                                        Active
                                    </span>
                                @else
                                    <span class="text-danger form-control shadow border-0">
                                        Inactive
                                    </span>
                                @endif
                            </div>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="email">Role</label>
                                <span class="text-gray-700 form-control shadow border-0">
                                    {{ \App\Models\Role::find($roleID)->description ?? 'N/A' }}
                                </span>
                            </div>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div role="separator" class="dropdown-divider border-3 border-info"></div>
                    <h2 class="h5 my-4">Department</h2>
                    <div class="row">
                        <div class="col-sm-9 mb-3">
                            <div class="form-group">
                                <label for="address">Department</label>
                                <span class="text-info form-control shadow border-0">
                                    {{ \App\Models\Department::find($departmentID)->dept_name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-3 mb-3">
                            <div class="form-group">
                                <label for="number">Short Name</label>
                                <span class="text-danger form-control shadow border-0">
                                    {{ \App\Models\Department::find($departmentID)->dept_abbr ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    {{--<div class="mt-3">
                        <button type="submit" class="btn btn-gray-800 mt-2 animate-up-2">Save All</button>
                    </div>--}}
                </form>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card shadow border-0 text-center p-0">
                        {{--<div wire:ignore.self class="profile-cover rounded-top" data-background="../assets/img/profile-cover.jpg"></div>--}}
                        <div wire:ignore.self class="profile-cover rounded-top profile-photo-custom"></div>
                        <div class="card-body pb-5">
                            <img src="/assets/img/illustrations/University-Logo-New-Vertical-White.png" style="width:250px;" class="avatar-xl rounded-circle mx-auto mt-n10 mb-4" alt="{{auth()->user()->last_name}}">
                            <h4 class="h3">
                                {{  auth()->user()->other_names ? auth()->user()->other_names . ' ' . auth()->user()->last_name : 'User Name'}}
                            </h4>
                            <h5 class="fw-normal text-gray-500">Account Created on:</h5>
                            <p class="text-gray-500 mb-1">{{ date('jS M Y h:i:s A', strtotime($this->user->created_at)) }}</p>
                            <p class="text-gray-400 mb-4">
                                <strong>
                                    {{ \Carbon\Carbon::parse($this->user->created_at)->diffForHumans() }}
                                </strong>
                            </p>
                            @if (Auth::user()->hasRole('Admin'))
                                <a class="btn btn-sm btn-success d-inline-flex align-items-center me-2" href="#">
                                    <svg class="icon icon-xs me-1" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z">
                                        </path>
                                    </svg>
                                    Change Role
                                </a>
                                <a class="btn btn-sm btn-info" href="#">Deactivate</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
