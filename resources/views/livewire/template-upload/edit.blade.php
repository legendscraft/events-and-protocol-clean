@php use App\Models\TemplateType; @endphp
<div>
    <title>{{env('APP_NAME')}} - Show Template Documents</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Template Documents</li>
                <li class="breadcrumb-item active" aria-current="page">Show Template Documents</li>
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
                <h1 class="h4" style="margin-left: 15px">Template Documents</h1>
                <p class="mb-0" style="margin-left: 15px">
                    Edit Current Uploaded Document :
                    <span class="text-info">{{ basename($this->templateUpload->file_path) }}</span>
                </p>
            </div>

            <div>
                <a href="{{route('template-upload')}}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    &nbsp;View Template Documents
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:10px;">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <form wire:submit.prevent="update" autocomplete="off">
                            <label for="description">Template Type Name </label>
                            <textarea cols="4" rows="1" class="form-control" id="name" wire:model="name"
                                      readonly></textarea>

                            {{--                            <select wire:model="template_type_id" class="form-control" >--}}
                            {{--                                <option value="">Select Template Type</option>--}}
                            {{--                                @foreach ($templateTypes as $templateType)--}}
                            {{--                                    <option value="{{ $templateType->id }}">{{ $templateType->name }}</option>--}}
                            {{--                                @endforeach--}}
                            {{--                            </select>--}}

                            <div class="form-group mt-2">
                                <label for="description">Description</label>
                                <textarea cols="4" rows="2" class="form-control" id="description"
                                          wire:model="description" readonly></textarea>
                            </div>


                            {{--                            <div class="form-group mt-2">--}}
                            {{--                                <label for="file">Uploaded Document</label>--}}
                            {{--                                @if ($file)--}}
                            {{--                                    <div>--}}
                            {{--                                        <span>{{ $file->getClientOriginalName() }}</span>--}}
                            {{--                                        <button type="button" class="btn btn-link" wire:click="clearFile">Remove</button>--}}
                            {{--                                    </div>--}}
                            {{--                                @else--}}
                            {{--                                    <input type="file" class="form-control" id="file" wire:model="file">--}}
                            {{--                                    @error('file') <span class="text-danger">{{ $mess````````````````````````age }}</span> @enderror--}}
                            {{--                                @endif--}}
                            {{--                            </div>--}}
                            <div class="form-group mt-2">
                                @if($templateUpload->template_type_id == TemplateType::where('name', 'Guest List')->first()->id)
                                    <label for="eventId">Event Name</label>
                                    <input type="text" class="form-control"
                                           value="{{ $templateUpload->event->title ?? '' }}" readonly>
                                @endif
                            </div>

                            <div class="form-group mt-2">
                                <label for="file">Uploaded Document</label>

                                @if ($templateUpload->file_path)
                                    <div>
                                        <span>{{ basename($templateUpload->file_path) }}</span>
                                        <button type="button" class="btn btn-link" onclick="confirmFileRemoval()">
                                            Remove
                                        </button>
                                    </div>

                                    {{-- Display notification for Guest List templates --}}
                                    @if($templateUpload->templateType->name === 'Guest List')
                                        <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert"
                                             style="border: 1px solid #f0ad4e; background-color: #fcf8e3; color: #8a6d3b;">
                                            <strong>Warning! </strong> Removing this file will also delete associated
                                            guests, and it is not reversible.
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                                    aria-label="Close"></button>
                                        </div>
                                    @endif
                                @else
                                    <input type="file" class="form-control" id="file" wire:model="file" required>
                                    @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                                @endif
                            </div>


                            <div class="form-group mt-2">
                                <div class="mb-3">
                                    <span class="h6 fw-bold">Active/Inactive</span>
                                </div>
                                <div class="form-check form-switch">
                                    @if($this->active == 1)
                                        <input class="form-check-input" wire:model="active" value="0" type="checkbox"
                                               id="flexSwitchCheckChecked" checked>
                                        <label class="form-check-label" for="flexSwitchCheckChecked">Deactivate?</label>
                                    @else
                                        <input class="form-check-input" wire:model="active" value="1" type="checkbox"
                                               id="flexSwitchCheckChecked">
                                        <label class="form-check-label" for="flexSwitchCheckChecked">Activate?</label>
                                    @endif
                                    @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mt-3">
                                {{--<button type="submit" class="btn btn-danger">Edit Template Documents</button>--}}
                                <button type="button" class="btn btn-danger" wire:click="update">Edit Template
                                    Documents
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-7 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div class="chart-area" wire:ignore>
                            <canvas id="templateUploadsBreakdownChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{--<script type="text/javascript">
    window.$wireui.notify({
        title: 'Profile saved!',
        description: 'Your profile was successfully saved',
        icon: 'success'
    })
</script>--}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmFileRemoval() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this! ",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: "No, cancel!",
        }).then((result) => {
            if (result.isConfirmed) {
                // Trigger the Livewire method to clear the file and delete guests
            @this.call('clearFile')
                ;
                Swal.fire({
                    title: 'Deleted!',
                    text: 'The document has been deleted.',
                    icon: 'success'
                });
            } else if (result.isDismissed) {
                Swal.fire({
                    title: 'Cancelled',
                    text: 'Your document is safe :)',
                    icon: 'error'
                });
            }
        });
    }
</script>


<script>
    $(document).ready(function () {
        // Javascript method's body can be found in assets/js/demos.js
        demo.initDashboardPageCharts();
    });
</script>
<script>
    $(document).ready(function () {
        initChartJs()
    });

    function initChartJs() {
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
        const templateUploads = JSON.parse('<?php print_r($templateUploads); ?>');
        for (const [key, value] of Object.entries(templateUploads)) {
            labels.push(key.split('_').join(' '));
            data.push(value);
            // backgroundColor.push('#00c0ef');
            // The lines below select a random background color from the array
            const random = Math.floor(Math.random() * backgroundColorDeclaration.length);
            backgroundColor.push(backgroundColorDeclaration[random]);
        }
        //-------------
        //- BAR CHART FOR TEMPLATE UPLOADS-
        //-------------
        // Get context with jQuery - using jQuery's .get() method.
        var donutChartCanvas = $('#templateUploadsBreakdownChart').get(0).getContext('2d')
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Template Documents',
                    data: data,
                    backgroundColor: backgroundColor,
                }
            ]
        }
        var donutOptions = {
            maintainAspectRatio: true,
            responsive: true,
            locale: 'en-US'
        }
        // Create pie, bar or donut chart
        // You can switch between pie, bar and donut using the method below.
        new Chart(donutChartCanvas, {
            type: 'bar',
            data: donutData,
            options: donutOptions
        })
    }
</script>
