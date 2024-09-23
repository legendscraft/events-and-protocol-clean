<div>
    <title>{{env('APP_NAME')}} - Roles & Permissions</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Roles & Permissions</li>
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
                <h1 class="h4" style="margin-left: 15px">Roles & Permissions</h1>
                <p class="mb-0" style="margin-left: 15px">View Roles & Permissions</p>
            </div>
            <div>
                <a href="{{ route('create-role')}}" class="btn btn-danger d-inline-flex align-items-center" disabled>
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    &nbsp;Create Role & Add Permission
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow" style="margin-left:15px; width:99%">
        <div class="card-body">
            <div class="table-responsive">
                <table id="roles" class="table table-centered table-nowrap mb-0 rounded table-hover">
                    <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">#</th>
                        <th class="border-0">Role Name</th>
                        <th class="border-0">Display Name</th>
                        <th class="border-0">Description</th>
                        <th class="border-0">Date Created/Updated</th>
                        <th class="border-0">Created/Updated By</th>
                        <th class="border-0 rounded-end">Actions</th>
                        {{-- <th class="border-0">Permissions</th> --}}
                    </tr>
                    </thead>
                    <tbody>
                    <!-- Item -->
                    @php $count = 0; @endphp
                    @foreach($roles as $role)
                        <tr>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{++$count}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{$role->name}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{$role->display_name}}</span></div>
                                </a>
                            </td> 
                           <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6 fw-bolder">{{$role->description}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{date('jS M Y H:i',strtotime($role->updated_at))}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div>
                                        @if(is_null($role->created_by))
                                            <span class="h6">
                                            <i class="fa fa-cog" aria-hidden="true"></i>
                                            System
                                        </span>
                                        @else
                                            <span class="h6">{{$role->other_names}}</span>
                                        @endif
                                    </div>
                                </a>
                            </td>
                            <td class="border-0">
                                <div class="btn-group">
                                    <button class="btn btn-link text-dark dropdown-toggle dropdown-toggle-split m-0 p-0"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                            </path>
                                        </svg>
                                        <span class="visually-hidden">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu dashboard-dropdown dropdown-menu-start mt-2 py-1 border-gray-200">
                                        
                                        <a class="dropdown-item d-flex align-items-center text-info" href="{{route('show-role', $role->id)}}">
                                            <i class="fa fa-eye" aria-hidden="true"></i>
                                            &nbsp;View
                                        </a>
                                        @if (Gate::allows('permission','edit-role'))  
                                        <a class="dropdown-item d-flex align-items-center text-info" href="{{route('edit-role', $role->id)}}">
                                            <i class="fa fa-pen" aria-hidden="true"></i>
                                            &nbsp;Edit
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            {{-- <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div>
                                        <span class="h6 text-tertiary">
                                            <ol>
                                            @foreach ($role->permissions as $permission)
                                                    <li>{{$permission->name}}</li>
                                                @endforeach
                                            </ol>
                                        </span>
                                    </div>
                                </a>
                            </td> --}}
                        </tr>
                        <!-- End of Item -->
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $("#roles").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#roles_wrapper .col-md-6:eq(0)');
</script>
