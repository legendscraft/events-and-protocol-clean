<div>
    <title>{{ env('APP_NAME') }} - Create Event Categories</title>
    <div class="py-4">
        <!-- Breadcrumb and header code -->

        <div class="row" style="margin-left:10px;">
            <div class="col-12 col-sm-6 col-xl-4 mb-4">
                <div class="card border-0 shadow">
                    <div class="card-body">
                        <form wire:submit.prevent="submit" autocomplete="off">
                            <div class="form-group">
                                <label for="name">Event Categories Name</label>
                                <input type="text" class="form-control" id="name" placeholder="E.g. Student event" wire:model="name">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <input type="text" class="form-control" id="description" placeholder="E.g. This event..." wire:model="description">
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <!-- Subcategory Selection -->
                            <div wire:ignore class="form-group">
                                <label for="subcategories">Event Subcategories</label><br>
                                <select class="form-control" id="subcategories" multiple wire:model="selectedSubcategories">
                                    <!-- Display each distinct subcategory only once -->
                                    @foreach($event_subcategories as $subcategory)
                                        <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- Subcategory Selection -->

                            <div class="form-group">
                                <label for="active">Status</label>
                                <select class="form-control" id="status" wire:model="active">
                                    <option value="">Select Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('active') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-info">Save Event Category</button>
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
                                <canvas id="event_categoriesBreakdownChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:load', function () {
        $('#subcategories').select2({
            theme: 'bootstrap4'
        }).on('change', function () {
        @this.set('selectedSubcategories', $(this).val());
        });
    });

    $(document).ready(function() {
        // Initialize the chart
        demo.initDashboardPageCharts();
    });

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
        const event_categories = JSON.parse('<?php print_r($event_categories); ?>');
        for (const [key, value] of Object.entries(event_categories)) {
            labels.push(key.split('_').join(' '));
            data.push(value);
            const random = Math.floor(Math.random() * backgroundColorDeclaration.length);
            backgroundColor.push(backgroundColorDeclaration[random]);
        }
        var donutChartCanvas = $('#event_categoriesBreakdownChart').get(0).getContext('2d');
        var donutData = {
            labels: labels,
            datasets: [
                {
                    label: 'Active vs Inactive Event Categories',
                    data: data,
                    backgroundColor: backgroundColor,
                }
            ]
        };
        var donutOptions = {
            maintainAspectRatio: true,
            responsive: true,
            locale: 'en-US'
        };
        new Chart(donutChartCanvas, {
            type: 'bar',
            data: donutData,
            options: donutOptions
        });
    });
</script>
