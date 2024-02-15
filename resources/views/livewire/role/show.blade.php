<div>
    <title>{{env('APP_NAME')}} - Role Permissions</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Role Permissions</li>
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
                <h1 class="h4" style="margin-left: 15px">
                    <span class="text-info fw-bolder">
                        {{$role->name}}
                    </span>
                    Role Permissions
                </h1>
                <p class="mb-0" style="margin-left: 15px">View Role Permissions</p>
            </div>
            <div>
                <a href="{{route('roles')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-plus" aria-hidden="true"></i>
                    &nbsp;View All Roles & Permissions
                </a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table id="rolePermissions" class="table table-centered table-nowrap mb-0 rounded table-hover">
                    <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">#</th>
                        <th class="border-0">Permission Name</th>
                    </tr>
                    </thead>
                    <tbody>
                    <!-- Item -->
                    @php $count = 0; @endphp
                    @foreach($role->permissions as $permission)
                        <tr>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{++$count}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div>
                                        <div class="form-check text-info">
                                            <input class="form-check-input" type="checkbox" value="" id="{{$permission->name}}" checked>
                                            <label class="form-check-label" for="{{$permission->name}}">
                                                <span class="h6 fw-bolder">{{$permission->name}}</span>
                                            </label>
                                        </div>
                                    </div>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    <!-- End of Item -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $("#rolePermissions").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#rolePermissions_wrapper .col-md-6:eq(0)');
</script>
