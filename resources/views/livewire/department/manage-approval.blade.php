@if(Auth::user()->hasRole('HoD') || Auth::user()->hasRole('Admin'))
<div>
    <style>
        /* Ensure the table is scrollable horizontally */
        .table-responsive {
            overflow-x: auto;
        }
    </style>
    <title>{{env('APP_NAME')}} - Manage Approvals</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Manage Approvals</li>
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
                <h1 class="h4" style="margin-left: 15px">Manage Approvals</h1>
                <p class="mb-0" style="margin-left: 15px">
                    Manage Approvals for:
                    <span class="text-info">{{$this->department->dept_name}}</span>
                </p>
            </div>
            <div>
                <a href="{{route('department')}}" class="btn btn-info d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;Department List
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:10px;">
        <div class="col-12 col-sm-6 col-xl-6 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <form wire:submit.prevent="submit" autocomplete="off">
                            <div class="form-group mt-2">
                                <label for="description">Approver Level</label>
                                <select wire:model="approval_level_id" class="form-control">
                                    <option value="">Select Approval Level</option>
                                    @foreach($approvalLevels as $approvalLevel)
                                        <option value="{{ $approvalLevel->id }}">{{ $approvalLevel->level }}</option>
                                    @endforeach
                                </select>
                                @error('approval_level_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group mt-2">
                                <label for="description">Approver Name</label>
                                <select wire:model="user_id" class="form-control">
                                    <option value="">Select Approver</option>
                                    @foreach ($availableApprovers as $availableApprover)

                                    <option value="{{ $availableApprover->id}}">{{ $availableApprover->other_names}}</option>
                                    @endforeach
                                </select>
                                @error('approval_level_id') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group mt-2">
                                <label for="can_approve_own_requests">Can Approve Own requests? </label>
                                <input type="checkbox" class="form-check-input" id="can_approve_own_requests" wire:model.defer="can_approve_own_requests" checked>
                                <label class="form-check-label" for="can_approve_own_requests">Yes</label>
                            </div>
                            <div class="form-group mt-2">
                                <div class="mb-3">
                                    <span class="h6 fw-bold">Active/Inactive</span>
                                </div>
                                <div class="form-group">
                                    <select class="form-control" wire:model="active">
                                        <option value="">Select Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive </option>
                                    </select>
                                    @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="button" class="btn btn-danger" wire:click="submit">Add Approver</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-12 col-sm-6 col-xl-6 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div id="noApproversMessage" style="display:none;">
                            No approvers found in this department.
                        </div>
                        <div class="chart-area" wire:ignore>
                            <canvas id="approvalLevelsChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow" style="margin-left:15px;">
        <div class="card-body">
            <div class="table-responsive">
                <table id="departments" class="table table-centered table-nowrap mb-0 rounded table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0">Approver Name</th>
                            <th class="border-0">Approval Level</th>
                            <th class="border-0">Can Approve Own Requests?</th>
                            <th class="border-0">Date Created/Updated</th>
                            <th class="border-0">Active/Inactive</th>
                            <th class="border-0">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $count = 0; @endphp
                        @foreach($departmentApprovers as $approver)
                            <tr>
                                <td class="border-0">
                                    <a href="#" class="d-flex align-items-center">
                                        <div><span class="h6">{{++$count}}</span></div>
                                    </a>
                                </td>
                                <td class="border-0">
                                    <a href="#" class="d-flex align-items-center">
                                        <div><span class="h6">{{$approver->name}}</span></div>
                                    </a>
                                </td>
                                <td class="border-0">
                                    <a href="#" class="d-flex align-items-center">
                                        <div><span class="h6">{{$approver->level}}</span></div>
                                    </a>
                                </td>
                                <td class="border-0">
                                    <a href="#" class="d-flex align-items-center">
                                        <div>
                                            @if($approver->can_approve_own_requests === 1)
                                                <span class="text text-success">Yes</span>
                                            @else
                                                <span class="text text-danger">No</span>
                                            @endif
                                        </div>
                                    </a>
                                </td>
                                <td class="border-0">
                                    <a href="#" class="d-flex align-items-center">
                                        <div><span class="h6">{{date('jS M Y H:i',strtotime($approver->created_at))}}</span></div>
                                    </a>
                                </td>
                                <td class="border-0">
                                    <div class="d-flex align-items-center">
                                        @if($approver->active == 1)
                                            <span class="h6 text-success">Active</span>
                                        @else
                                            <span class="h6 text-danger">Inactive</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="border-0">
                                    <button wire:click="changeStatus({{ $approver->id }})" class="btn btn-sm {{ $approver->active == 1 ? 'btn-danger' : 'btn-success' }}">
                                        {{ $approver->active == 1 ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            Livewire.on('refreshDataTable', () => {
                $('#departments').DataTable().ajax.reload(); // Reload DataTable when Livewire component is refreshed
            });

            $("#departments").DataTable({
                "responsive": false,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": [],
                "pageLength": 5,
                "initComplete": function(settings, json) {
                    Livewire.hook('afterDomUpdate', () => {
                        $('#departments').DataTable().ajax.reload(); // Reload DataTable after Livewire update
                    });
                }
            });
        });
    </script>

    <script>
        Livewire.on('refreshComponent', () => {
            window.location.reload(); // Reload the page to refresh the component
        });
    </script>
<script>
    document.addEventListener('livewire:load', function () {
        initApprovalLevelsChart(@json($approvalLevelsData));
    });

    function initApprovalLevelsChart(data) {
        var levels = [];
        var counts = [];

        if (data.length === 0) {
            document.getElementById('noApproversMessage').style.display = 'block';
            document.getElementById('approvalLevelsChart').style.display = 'none';
            return;
        } else {
            document.getElementById('noApproversMessage').style.display = 'none';
            document.getElementById('approvalLevelsChart').style.display = 'block';
        }

        data.forEach(function(item) {
            levels.push(item.level);
            counts.push(item.total);
        });

        var ctx = document.getElementById('approvalLevelsChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: levels,
                datasets: [{
                    data: counts,
                    backgroundColor: [
                        '#FF6384', // Red
                        '#36A2EB', // Blue
                        '#FFCE56', // Yellow
                        '#4BC0C0', // Green
                        '#9966FF', // Purple
                        '#FF9F40', // Orange
                        '#E74C3C', // Red Dark
                        '#3498DB', // Blue Light
                        '#F1C40F', // Yellow Light
                        '#1ABC9C', // Teal
                        '#9B59B6', // Violet
                        '#F39C12', // Orange Dark
                    ],
                    borderColor: [],
                    // borderWidth: 2 // Thicker border for better visibility
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'right',
                    },
                },
            }
        });
    }
</script>
@endif
