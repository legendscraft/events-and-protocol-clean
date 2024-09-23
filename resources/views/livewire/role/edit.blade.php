<div>
    <title>{{env('APP_NAME')}} - Edit Roles</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Roles</li>
                <li class="breadcrumb-item active" aria-current="page">Show Roles</li>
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
                <h1 class="h4" style="margin-left: 15px">Roles</h1>
                <p class="mb-0" style="margin-left: 15px">
                    Roles :
                    <span class="text-info">{{$this->role->name}}</span>
                </p>
            </div>
            <div>
                <a href="{{route('roles')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Roles
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:10px; width:99%">
        <div class="col-12 col-xl-12 mb-6">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <form wire:submit.prevent="update" autocomplete="off">
                            <div class="form-group">
                                <label for="name">Role Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Admin" wire:model="name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="display_name">Display Name</label>
                                <input type="text" class="form-control" id="display_name" placeholder="Administrator" wire:model="display_name">
                                @error('display_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" class="form-control" id="description" placeholder="Administrator Role" wire:model="description">
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            
                            <div wire:ignore class="form-group" style="overflow-x: auto;">
                                <label for="permissions">Permissions</label>
                                <select class="form-control" id="permissions" multiple wire:model="selectedPermissions">
                                    @foreach($permissions as $permission)
                                        <option value="{{ $permission->id }}">{{ $permission->display_name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedPermissions') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            

                            <div class="mt-3">
                                {{--<button type="submit" class="btn btn-danger">Edit Department</button>--}}
                                <button type="button" class="btn btn-danger" wire:click="update">Edit Role</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="col-12 col-sm-6 col-xl-7 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div class="chart-area" wire:ignore>
                            <canvas id="VenueBreakdownChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

    </div>
</div>

@livewireScripts

<script type="text/javascript">
    document.addEventListener('livewire:load', function () {
        $('#permissions').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
            @this.set('selectedPermissions', $(this).val());
        });
    });
</script>

{{--<script type="text/javascript">
    window.$wireui.notify({
        title: 'Profile saved!',
        description: 'Your profile was successfully saved',
        icon: 'success'
    })
</script>--}}

{{-- <script>
    $(document).ready(function() {
        // Javascript method's body can be found in assets/js/demos.js
        demo.initDashboardPageCharts();
    });
</script>
<script>
    $(document).ready(function() {
        var labels = [];
        var data = [];
        var backgroundColor = [];
        var backgroundColorDeclaration = [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)'
        ];
        const venues = JSON.parse('<?php print_r($Venues);?>');
        for (const [key, value] of Object.entries(venues)) {
            labels.push(key.split('_').join(' '));
            data.push(value);
            // backgroundColor.push('#00c0ef');
            // The lines below select a random background color from the array
            const random = Math.floor(Math.random() * backgroundColorDeclaration.length);
            backgroundColor.push(backgroundColorDeclaration[random]);
        }
        //-------------
        //- BAR CHART FOR Venue Area-
        //-------------
        // Get context with jQuery - using jQuery's .get() method.
        var donutChartCanvas = $('#VenueBreakdownChart').get(0).getContext('2d')
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Venues',
                    data: data,
                    backgroundColor : backgroundColor,
                }
            ]
        }
        var donutOptions = {
            maintainAspectRatio : true,
            responsive : true,
            locale: 'en-US'
        }
        // Create pie, bar or donut chart
        // You can switch between pie, bar and donut using the method below.
        new Chart(donutChartCanvas, {
            type: 'bar',
            data: donutData,
            options: donutOptions
        })
    });
</script> --}}

