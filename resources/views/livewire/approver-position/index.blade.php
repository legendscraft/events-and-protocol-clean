<div>

    <title>{{env('APP_NAME')}} - Approver Position</title>

    <div class="py-4">
        <div class="m-2">
            @if (session()->has('auth-message'))
                <div class="alert alert-success {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                    {{ session('auth-message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg"><path
                                stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Approver Position</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4" style="margin-left: 15px">Approver Position</h1>
                <p class="mb-0" style="margin-left: 15px">Create, Edit or Deactivate a Approver Position</p>
            </div>
            @if(Gate::allows('permission','create-event-approver-positions'))
                <div>
                    <a href="{{route('create-approverPosition')}}" class="btn btn-danger d-inline-flex align-items-center">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        &nbsp;Create a Approver Position
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow" style="margin-left:15px;">
        <div class="card-body">
            <div class="table-responsive">
                <div class="row mb-2" style="margin-left:10px; width:99%">
                    <div class="col-12 col-xl-12">
                        <div class="alert alert-warning alert-dismissible fade show m-0 flex-grow-1 d-flex align-items-center justify-content-center border border-warning border-2" role="alert" style="color: #8a6d3b;">
                                <span>
                                    <strong>Kindly note: </strong> Please use <i class="fa fa-grip-vertical text-muted"></i> to adjust the Positions of the Approval Levels.
                                </span>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
                <table  class="table table-centered table-nowrap mb-0 rounded table-hover">
                    <thead class="thead-light">
                    <tr>
                        {{-- <th class="border-0 rounded-start">#</th> --}}
                        <th></th>
                        <th class="border-0">Approver Level</th>
                        <th class="border-0">Position</th>
                        <th class="border-0">Date Created/Updated</th>
                        <th class="border-0 rounded-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody wire:sortable="updateApproverPosition" >
                    <!-- Item -->
                    {{-- @php
                        $count = 0;
                    @endphp --}}
                    @foreach($approvalLevels as $approvalLevel)
                        <tr wire:sortable.item="{{ $approvalLevel->id }}" wire:key="approvalLevel-{{ $approvalLevel->id }}" >
                            {{-- <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{++$count}}</span></div>
                                </a>
                            </td> --}}
                            <td wire:sortable.handle style="width:10px; cursor:move"><i class="fa fa-grip-vertical text-muted"></i></td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    {{--<div><span class="h6">{{$facilitatorItem->facilitators->last()?->name}}</span></div>--}}
                                    <div><span class="h6">{{$approvalLevel->level}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{$approvalLevel->position}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                <a href="#" class="d-flex align-items-center">
                                    <div><span class="h6">{{date('jS M Y H:i',strtotime($approvalLevel->updated_at))}}</span></div>
                                </a>
                            </td>
                            <td class="border-0">
                                {{-- <div class="btn-group">
                                    <button class="btn btn-link text-dark dropdown-toggle dropdown-toggle-split m-0 p-0"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <svg class="icon icon-xs" fill="currentColor" viewBox="0 0 20 20"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M6 10a2 2 0 11-4 0 2 2 0 014 0zM12 10a2 2 0 11-4 0 2 2 0 014 0zM16 12a2 2 0 100-4 2 2 0 000 4z">
                                            </path>
                                        </svg>
                                        <span class="visually-hidden">Toggle Dropdown</span>
                                    </button> --}}
                                    {{-- <div class="dropdown-menu dashboard-dropdown dropdown-menu-start mt-2 py-1 border-gray-200"> --}}
                                        @if (Gate::allows('permission','edit-event-approver-positions'))
                                            <a class="align-items-center text-info " href="{{route('edit-approverPosition', $approvalLevel->id)}}">
                                                <i class="fa fa-pen" aria-hidden="true"></i>
                                                &nbsp;Edit
                                            </a>
                                        @endif
                                        @if(Auth::user()->hasRole('Admin') && Gate::allows('permission','delete-event-approver-positions'))
                                            <a class="align-items-center text-danger p-3" wire:click="deleteApprovalLevel({{ $approvalLevel->id }})">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                                &nbsp;Delete
                                            </a>
                                        @endif
                                        @if($approvalLevel->trashed())
                                        @if(Auth::user()->hasRole('Admin'))
                                            <a class="align-items-center text-info" wire:click="restoreApprovalLevel({{ $approvalLevel->id }})">
                                                <i class="fas fa-undo" aria-hidden="true"></i>
                                                &nbsp;Restore
                                            </a>
                                        @endif
                                    @endif

                                        {{-- @endif --}}
                                    {{-- </div>
                                </div> --}}
                            </td>
                        </tr>
                        <!-- End of Item -->
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .draggable-mirror {
        background-color: white;
        width: inherit;
        display: flex;
        justify-content: space-between;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
</style>
