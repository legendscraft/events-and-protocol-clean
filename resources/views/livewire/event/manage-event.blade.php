<div>
    <title>{{env('APP_NAME')}} - Event Management</title>
    <div class="py-4">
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
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Event Management</li>
            </ol>
        </nav>
        <div>
            @if (session()->has('message'))
                <div class="alert {{session('alert-class')}}">
                    {{ session('message') }}
                </div>
            @endif
        </div>
        {{--<div class="d-flex justify-content-end w-100 flex-wrap">
            <div class="mb-2 mb-lg-0">
                <div>
                    <a href="{{route('dashboard')}}" class="btn btn-danger d-inline-flex align-items-center">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        &nbsp;Home
                    </a>
                </div>
            </div>
        </div>--}}
        <div class="mb-2 mb-lg-0">
            <h1 class="h4 text-danger">Finalize your event creation</h1>

            <div class="col-lg-12 p-2" style="margin-left: 15px;">
                <div class="row">
                    <div class="col-md-4 m-2 shadow-lg rounded border border-3 border-warning p-2">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-gray-500">Event Name: <span class="text-info">{{$eventDetail->title}}</span></p>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                            <p class="h6 text-gray-500">Department: <span class="text-info">{{$eventDetail->dept_name}} - {{$eventDetail->dept_abbr}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-2 shadow-lg rounded border border-3 border-warning p-2">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-gray-500">Starts: <span class="text-success">{{date('jS M Y H:i',strtotime($eventDetail->start))}}</span></p>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                            <p class="h6 text-gray-500">Ends: <span class="text-danger">{{date('jS M Y H:i',strtotime($eventDetail->end))}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-2 shadow-lg rounded border border-3 border-warning p-2">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-gray-500">Total Attendees: <span class="text-info">{{$eventDetail->no_of_attendees}}</span></p>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                            <p class="h6 text-gray-500">Has VIP?: <span class="text-info">@if($eventDetail->vip_present == 1) Yes @else No @endif</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-3 m-2 shadow-lg rounded border border-3 border-warning p-2">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-gray-500">Venue Type: <span class="text-info">{{$eventDetail->venue_type_name}}</span></p>
                            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
                            <p class="h6 text-gray-500">Venue: <span class="text-info">{{$eventDetail->venue_name}}</span></p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow" style="margin-left: 15px;">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-9 bg-transparent border-0">
                    <div class="card-header bg-gray-200">

                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-4 p-2">
                                <h4 class="text-left">Add Facilitator Items</h4>
                                <h4 class="small">Use the search bar to find additional items</h4>
                            </div>
                            <div class="col-md-4 p-2">
                                <button class="btn btn-mb btn-info text-white">
                                    <i class="fa fa-shopping-basket" aria-hidden="true"></i>
                                    View Basket
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="facilitator_items" class="table table-centered table-nowrap mb-0 rounded table-hover">
                                <thead>
                                    <tr>
                                        <th class="border-0 rounded-start">#</th>
                                        <th class="border-0">Facilitator</th>
                                        <th class="border-0">Item ID</th>
                                        <th class="border-0">Item Name</th>
                                        <th class="border-0">Charges (KSh)</th>
                                        <th class="border-0">Units</th>
                                        <th class="border-0">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php $count = 0; @endphp
                                @foreach($this->eventFacilitationDetails as $eventFacilitationDetail)
                                    @if(is_object($eventFacilitationDetail)) {{-- Check if $facilitator is an object --}}
                                        @if($eventFacilitationDetail->event_type_charged == $eventFacilitationDetail->event_type)
                                            <tr>
                                                <td>{{ ++$count }}</td>
                                                <td>{{ $eventFacilitationDetail->name }}</td>
                                                <td>{{ $eventFacilitationDetail->item_id }}</td>
                                                <td>{{ $eventFacilitationDetail->item_name }}</td>
                                                <td>{{ number_format($eventFacilitationDetail->item_charge, 2) }}</td>
                                                <td>
                                                    {{--<input class="form-control border-warning" type="number" wire:model.defer="requestedUnits.{{ $eventFacilitationDetail->item_id }}" placeholder="Your quantity requested">
                                                    @error("requestedUnits.$eventFacilitationDetail->item_id") <span class="text-danger">{{ $message }}</span> @enderror--}}
                                                    <input class="form-control border-warning item-units" type="number" min="1" placeholder="Quantity requested">
                                                </td>
                                                <td>
                                                    {{--<button class="btn btn-mb btn-info text-white" wire:click.prevent="storeFacilitatorItems('{{ $eventFacilitationDetail->item_id }}')">
                                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                        Add
                                                    </button>--}}
                                                    <button class="btn btn-mb btn-info text-white add-item-btn">
                                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                        Add
                                                    </button>
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card col-md-3 border-2 border-gray-100 shadow-lg">
                    <div class="card-header bg-gray-50">
                        <h4>Upload Guest List</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 text-center">
                            <button class="btn btn-gray-300" wire:click="downloadGuestListTemplate">
                                <i class="fa fa-download" aria-hidden="true"></i>
                                Download Guest List Template
                            </button>
                        </div>

{{--                        <div class="card-header bg-gray-100   shadow-lg rounded border border-3 border-warning p-2" >--}}
{{--                            <div class="mb-3 text-center">--}}
{{--                                <label for="file" style="font-size: 18px; color: black;">Upload Document</label>--}}
{{--                                <input type="file" wire:model="file"  class="custom-file-input" id="file" accept=".xlsx">--}}
{{--                                @error('file') <span class="text-danger">{{ $message }}</span> @enderror--}}
{{--                            </div>--}}

{{--                            <div class="mb-3">--}}
{{--                                <label for="comment" style="font-size: 16px; color: black;">Comment:</label>--}}
{{--                                <textarea wire:model="comment" class="form-control" id="comment" rows="3"></textarea>--}}
{{--                            </div>--}}

{{--                            <div class="mb-3 text-center">--}}
{{--                                <button class="btn btn-primary" wire:click="uploadDocument">--}}
{{--                                    <i class="fa fa-upload" aria-hidden="true"></i>--}}
{{--                                    Upload Document--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        </div>--}}

                        <div class="card-header bg-gray-200 shadow-lg rounded border border-3 border-warning p-2"  >
                            <div class="mb-3 text-center">
                                <label for="file" style="font-size: 18px; color: black;">Upload Document</label>
                                <!--  wire:model directive to bind the file input to the Livewire property -->
                                <input type="file" id="file" class="custom-file-input" wire:model="file" accept=".xlsx" wire:loading.attr="disabled" wire:change="fileChanged">
                            </div>

                            <div class="mb-3">
                                <label for="comment" style="font-size: 16px; color: black;">Comment:</label>
                                <textarea id="comment" class="form-control" wire:model.defer="comment" rows="3"></textarea>
                                <!-- wire:model.defer to avoid immediate synchronization -->
                            </div>

                            <div class="mb-3 text-center">
                                <!--  wire:loading to show loading indicator during file upload -->
                                <button wire:click="uploadDocument" class="btn btn-mb btn-info text-white add-item-btn" wire:loading.attr="disabled">
                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                    Upload Document
                                </button>
                                <!--  wire:loading.remove to prevent component reset during file upload -->
                                <div wire:loading.remove>
                                    @if ($file)
                                        <span class="text-muted">File Selected: {{ $file->getClientOriginalName() }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>


            </div><br>
    <div class="mb-3 text-center">
        <button class="btn btn-primary" wire:click="submitData">Submit</button>
    </div>
</div>
            <script>
                document.addEventListener('livewire:load', function () {
                    const commentInput = document.getElementById('comment');
                    const fileInput = document.getElementById('file');
                    const uploadBtn = document.getElementById('uploadBtn');

                    let tempComment = '';
                    let tempFile = null;

                    commentInput.addEventListener('input', function (event) {
                        tempComment = event.target.value;
                    });

                    fileInput.addEventListener('change', function (event) {
                        tempFile = event.target.files[0];
                    });

                    uploadBtn.addEventListener('click', function () {
                        Livewire.emit('tempCommentUpdated', tempComment);
                        Livewire.emit('tempFileUpdated', tempFile);
                    });
                });
            </script>
            <script>
    $("#facilitator_items").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false, "pageLength": 5,
        // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        "buttons": [""]
    }).buttons().container().appendTo('#facilitator_items_wrapper .col-md-6:eq(0)');
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add click event listener to all buttons with the class 'add-item-btn'
        document.querySelectorAll('.add-item-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                // Get the item units value for this row
                var itemUnitsInput = this.closest('tr').querySelector('.item-units');
                var itemUnitsValue = itemUnitsInput.value;

                var itemIDValue = this.closest('tr').querySelector('td:nth-child(3)').textContent.trim();
                var itemChargeValue = this.closest('tr').querySelector('td:nth-child(5)').textContent.trim();

                console.log('Item Units:', itemUnitsValue);
                console.log('Item Charge:', itemChargeValue);
                console.log('Item ID:', itemIDValue);

                var SITEURL = '{{ url('/') }}';
                var eventUlid = '<?=$eventUlid;?>';
                var eventId = '<?=$eventId;?>';
                console.log('Event ID:', eventUlid);

                $.ajax({
                    url: SITEURL + "/add-facilitator-item/"+eventUlid,
                    data: {
                        "_token": "{{ csrf_token() }}",
                        itemUnitsValue: itemUnitsValue,
                        itemChargeValue: itemChargeValue,
                        itemIDValue: itemIDValue,
                        eventUlid: eventUlid,
                        eventId: eventId,
                    },
                    type: "POST",
                    success: function (data) {
                        if (data.error) {
                            // Handle error scenario
                            console.error("Error:", data.message);
                            // displayMessage("Error: " + data.message);
                            displayNotification(data.message, 0);
                        }else{
                            displayNotification(data.message, 1);
                        }
                    },
                    error: function (error) {
                        // Handle the error here
                    },
                    complete: function () {
                        // This block will be executed regardless of success or failure
                        console.log("Request completed");
                    }
                });
            });
        });
    });

    function displayNotification(message, status){
        var backgroundColor = '#02b50b';
        if(status == 0){
            backgroundColor = '#ff0505';
        }
        const notyf = new Notyf({
            position: {
                x: 'right',
                y: 'top',
            },
            types: [
                {
                    type: 'danger',
                    background: backgroundColor,
                    icon: {
                        className: 'fas fa-info-circle',
                        tagName: 'span',
                        color: '#fff'
                    },
                    dismissible: true
                }
            ]
        });
        notyf.open({
            type: 'danger',
            message: message
        });
    }

    document.getElementById('file').addEventListener('change', function() {
        var fileName = this.files[0].name.replace(/\.[^/.]+$/, ''); // Remove extension
        var alertBox = document.getElementById('fileName');
        var alertText = alertBox.querySelector('span');
        alertText.innerText = fileName + ' chosen! On its way to upload 🚀';
        alertBox.style.display = 'block'; // Show the alert box
    });

</script>


