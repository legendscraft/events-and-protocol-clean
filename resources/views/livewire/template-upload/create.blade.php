<div>
    <title>{{ env('APP_NAME') }} - Upload Document</title>
    <div class="py-4">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Template Uploads</li>
                <li class="breadcrumb-item active" aria-current="page">Upload Document</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between w-100 flex-wrap">
            <div class="mb-3 mb-lg-0">
                <h1 class="h4" style="margin-left: 15px">Upload Document</h1>
                <p class="mb-0" style="margin-left: 15px">Upload a document for a specific Template Type</p>
            </div>
            <div class="form-group mt-2">
{{--                <label for="description">Guest List Template</label>--}}
{{--                <small class="text-info">- This is a list of Guest attending the event</small>--}}
                {{-- <div class="mb-3">
                    <button class="btn btn-primary" wire:click="downloadTemplate">
                        <i class="fa fa-download" aria-hidden="true"></i>
                        Download Guest List Template
                    </button>
                </div> --}}
            </div>
            <div>
                <a href="{{ route('template-upload') }}" class="btn btn-warning d-inline-flex align-items-center">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                   View Uploaded Documents
                </a>
            </div>
        </div>
    </div>

    <div class="row" style="margin-left:10px;">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <!-- Upload Template -->
            <div class="card border-0 shadow">
                <div class="card-body">
                    <form wire:submit.prevent="submit" autocomplete="off">
                        <div class="form-group">
                            <label for="templateTypeId">Select Template Type *</label>
                            <select wire:model="templateTypeId" class="form-control">
                                <option value="">Select Template Type</option>
                                @foreach ($templateTypes as $templateType)
                                    <option value="{{ $templateType->id }}">{{ $templateType->name }}</option>
                                @endforeach
                            </select>
                            @error('templateTypeId') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Displaying Name and Description based on selected Template Type -->

                        <div class="form-group mt-2">
                            <label for="description">Template Type Description</label>
                            <textarea cols="4" rows="2" class="form-control" id="description" wire:model="description" readonly></textarea>
                        </div>

                        <!-- Selected event for Template type guest List -->
                        <div class="form-group mt-2">
                            @if ($templateTypeId == \App\Models\TemplateType::where('name', 'Guest List')->first()->id)
                                <label for="eventId">Select Event *</label>
                                <select wire:model="eventId" class="form-control">
                                    <option value="">Select Event</option>
                                    @foreach ($events as $event)
                                        <option value="{{ $event->id }}">{{ $event->title }}</option>
                                    @endforeach
                                </select>
                                @error('eventId') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>


                        <div class="form-group mt-2">
                            <label for="file">Upload Document *</label>
                            @if ($file)
                                <div>
                                    <span>{{ $file->getClientOriginalName() }}</span>
                                    <button type="button" class="btn btn-link" wire:click="clearFile">Remove</button>
                                </div>
                            @else
                                <input type="file" class="form-control" id="file" wire:model="file">
                                @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                            @endif
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-info">Upload Document</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-7 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="row d-block d-xl-flex align-items-center">
                        <div class="chart-area" wire:ignore>
                            <canvas id="template_uploadsBreakdownChart"></canvas>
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

<script>
    $(document).ready(function() {
        // Javascript method's body can be found in assets/js/demos.js
        demo.initDashboardPageCharts();
    });
</script>
<script>
    $(document).ready(function(){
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
        const template_uploads = JSON.parse('<?php print_r($template_uploads);?>');
        for (const [key, value] of Object.entries(template_uploads)) {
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
        var donutChartCanvas = $('#template_uploadsBreakdownChart').get(0).getContext('2d')
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Template Uploads',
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
    }
</script>





