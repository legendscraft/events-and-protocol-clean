<div>
    <title>{{env('APP_NAME')}} - Show User</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">User</li>
                <li class="breadcrumb-item active" aria-current="page">Show Users</li>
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
                <h1 class="h4" style="margin-left: 15px">Users</h1>
                <p class="mb-0" style="margin-left: 15px">
                    Edit Users :
                    <span class="text-info">{{$this->user->username}}</span>
                </p>
            </div>
            <div>
                <a href="{{route('users')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Users
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:15px; width:99%;">
        <div class="col-12 col-sm-6 col-xl-12 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <form wire:submit.prevent="update" autocomplete="off">
                            <div class="col-12 col-xl-12">
                                <div class="card card-body border-0 shadow mb-4">
                                    <h2 class="h5 my-4">Personal Information</h2>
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
                                </div>
                                <div class="card card-body border-0 shadow mb-4">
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
                                <div class="col-12 col-xl-12">
                                    <div class="row">
                                        <div class="col-12 mb-4">
                                            <div class="card shadow border-0 p-0">
                                                <div class="card-body pb-5">
                                                    <div class="text-center">
                                                        <h4 class="h3">
                                                            Roles & Groups
                                                        </h4>
                                                        <h5 class="fw-normal">Edit System Role / Group</h5>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 col-xl-12 p-4">
                                                            <h4 class="h5">Select Role</h4>
                                                            @foreach($roles as $role)
                                                                <div class="form-check">
                                                                    <input class="form-check-input"
                                                                           wire:model="selected_role"
                                                                           type="radio"
                                                                           name="exampleRadios"
                                                                           id="rolesRadios{{$role->id}}"
                                                                           value="{{$role->id}}"
                                                                           @if($user->hasRole($role->name)) checked @endif>
                                                                    <label class="form-check-label" for="rolesRadios{{$role->id}}">
                                                                        <span class="mr-3">{{$role->name}}</span>
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                        <div class="row">
                                                            <div class="col-12 col-xl-12 p-2">
                                                                @error('selected_role')
                                                                <div class="alert alert-danger" role="alert">
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                </div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <div class="mt-3">
                                <button type="button" class="btn btn-danger" wire:click="update">Edit User</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

