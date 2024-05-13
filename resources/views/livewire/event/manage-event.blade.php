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

            <div class="col-lg-12 p-2" style="margin-left: 15px;" wire:ignore>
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
                                <h4 class="small text-info">Click on an item to see more details.</h4>
                            </div>
                            <div class="col-md-4 p-2">
                                <a href="#basketItems" class="btn btn-mb btn-info text-white" id="viewBasketBtn">
                                    <i class="fa fa-shopping-basket" aria-hidden="true"></i>
                                    View Basket
                                </a>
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
                                        <th class="border-0">Charges (KSH)</th>
                                        <th class="border-0">Units</th>
                                        <th hidden>Description</th>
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

                                            @php
                                                $eventItemTotal = $this->eventItemTotals->where('item_id', $eventFacilitationDetail->item_id)->first();
                                            @endphp

                                            <td>
                                                <input class="form-control border-warning item-units" type="number" min="1" placeholder="{{ $eventItemTotal ? $eventItemTotal->units : '' }}">
                                            </td>

                                            <td hidden>{{ $eventFacilitationDetail->item_description }}</td>
                                            <td>
                                                @if($eventFacilitationDetail->approved == 1)
                                                    <button class="btn btn-mb btn-success text-white" disabled="disabled">
                                                        Approved!
                                                    </button>
                                                @else
                                                    <button class="btn btn-mb btn-info text-white add-item-btn">
                                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                        Add
                                                    </button>
                                                @endif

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
                        <div class="card-header bg-gray-200 shadow-lg rounded border border-3 border-warning p-2" >
                            <div class="mb-3 text-center">

                                <label for="file">Upload Document *</label>
                                <div >
                                    <span id="fileName" style="font-size:  16px"></span>
                                    <button id="rm-btn" style="display: none;" type="button" class="btn btn-link" wire:click="clearFile">Remove</button>
                                </div>
                                <input type="file" class="form-control" id="file"  wire:model="file" @if($file ) style="display: none;" @endif>
                                @error('file') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-3">
                                <label for="comment" style="font-size: 16px; color: black;">Comment:</label>
                                <textarea wire:model="comment" class="form-control" id="comment" rows="3"></textarea>
                            </div>

                            <div class="mb-3 text-center">
                                <button class="btn btn-primary" wire:click="uploadDocument">
                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                    Upload Document
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    {{-- Begin Basket --}}
    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
        <div class="card-body" wire:ignore>
            <div class="row">
                <div class="card col-md-12 bg-transparent border-0">
                    <div class="card-header bg-gray-200 shadow-lg">

                        <div class="row col-md-12 p-2 bg-transparent">
                            <div class="col-md-12">
                                <h3><i class="fa fa-shopping-basket" aria-hidden="true"> Items in my basket</i></h3>
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <div class="items-in-cart-list shadow-lg">
                            </div>
                            <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>
                            <div class="shadow-lg">
                                @if($eventDetails->isNotEmpty())
                                <table class="table table-centered table-nowrap mb-0 rounded table-hover">
                                    <thead>
                                        <tr>
                                            <th class="border-0">Event Category</th>
                                            <th class="border-0">Item Name (Venue)</th>
                                            <th class="border-0">Event Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($eventDetails as $eventDetail)
                                            <tr>
                                                <td>{{$eventDetail->event_category_name}}</td>
                                                <td>{{$eventDetail->venue_name}}</td>
                                                <td>{{$eventDetail->event_type_name}}</td>
                                            </tr>
                                        @endforeach
                                            <tr class="bg-gray-300">
                                                <td colspan="2">
                                                    <strong>Venue Charges</strong>
                                                </td>
                                                <td>{{$eventCharges}}</td>
                                            </tr>
                                    </tbody>
                                </table>
                            @else
                                <p>No event details found.</p>
                            @endif
                        </div>
                        </div>
                    </div>
                    {{--<table class="table table-centered table-nowrap mb-0 rounded table-hover">
                        <tbody>
                        <tr>
                            <td><b>Grand Total</b></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <b>Ksh
                                        <?php
                                        /*$grandTotal = 0;
                                        foreach ($eventItemTotals as $eventItemTotal) {
                                            $grandTotal += $eventItemTotal->units * $eventItemTotal->charges;
                                        }
                                        echo number_format($grandTotal + $eventDetail->charges, 2); // Adding additional charge of 25000*/
                                        ?>
                                </b>
                            </td>
                        </tr>
                        </tbody>
                    </table>--}}

                </div>
            </div>
        </div>
    </div>
    {{-- End Basket --}}

    <div role="separator" class="dropdown-divider border-4 border-gray-400 col-md-12"></div>

    <div class="card border-1 border-info shadow" style="margin-left: 15px;" id="basketItems">
        <div class="card-body" wire:ignore>
            <div class="row">
                {{-- <a href="{{route('event-approval', $this->eventUlid)}}" class="btn btn-block btn-tertiary shadow-lg">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                    Request for Approval(s)
                </a>  --}}
                
                <a href="{{route('requester-requests')}}" class="btn btn-block btn-tertiary shadow-lg">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                    Request for Approval(s)
                </a>
            </div>
        </div>
    </div>

    {{--<br>
    <div class="mb-3 text-center">
        <button class="btn btn-primary" wire:click="submitData">Submit</button>
    </div>--}}
</div>
{{--<script>--}}
{{--    $("#facilitator_items").DataTable({--}}
{{--        "responsive": true, "lengthChange": false, "autoWidth": false, "pageLength": 5,--}}
{{--        // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]--}}
{{--        "buttons": [""]--}}
{{--    }).buttons().container().appendTo('#facilitator_items_wrapper .col-md-6:eq(0)');--}}
{{--</script>--}}

{{--<script>--}}
{{--    $("#facilitator_items").DataTable({--}}
{{--        "responsive": true, "lengthChange": false, "autoWidth": false, "pageLength": 5,--}}
{{--        // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]--}}
{{--        "buttons": [""]--}}
{{--    }).buttons().container().appendTo('#facilitator_items_wrapper .col-md-6:eq(0)');--}}
{{--</script>--}}

<script>
    $(document).ready(function() {
        var table = $("#facilitator_items").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 5,
            "buttons": [""]
        });

        table.buttons().container().appendTo('#facilitator_items_wrapper .col-md-6:eq(0)');

        // Add click event listener to table rows
        $('#facilitator_items tbody').on('click', 'tr', function(event) {
            // Check if the click target is not the action button or the units input field
            if (!$(event.target).hasClass('add-item-btn') && !$(event.target).hasClass('item-units')) {
                // Check if the click target is one of the specific columns
                if ($(event.target).closest('td').index() === 1 || $(event.target).closest('td').index() === 2 ||
                    $(event.target).closest('td').index() === 3 || $(event.target).closest('td').index() === 4) {
                    var data = table.row(this).data();
                    // Parse description into a comma-separated string
                    var items = data[6].split(',').map(item => item.trim()).join(', ');
                    // Display data in SweetAlert with comma-separated string
                    Swal.fire({
                        title: data[3],
                        text: items,
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    });
</script>

<script>
    window.addEventListener('hide-input', event => {
        document.querySelector('input[type="file"]').style.display = 'none';
        document.getElementById('fileName').innerText = event.detail.fileName;
        document.getElementById('rm-btn').removeAttribute('style') ;
    });
    window.addEventListener('clear-file', evt =>  {
        document.querySelector('input[type="file"]').style.display = 'block';
        document.getElementById('fileName').innerText = ' ';
        document.getElementById('rm-btn').style.display = 'none'; // Hide the Remove button

        // Reset the value of the file input field to clear the selected file
        document.getElementById('file').value = '';
    });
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
                            // window.reload();
                            setTimeout(function (){
                                location.reload();
                            }, 1500);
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
</script>

<script>
    var SITEURL = '{{ url('/') }}';
    var eventUlid = '<?=$eventUlid;?>';
    var eventId = '<?=$eventId;?>';

    $(document).ready(function () {
        // Retrieve cart items
        $.ajax({
            url: SITEURL + "/get-cart-items/" + eventUlid,
            data: {
                "_token": "{{ csrf_token() }}",
                eventUlid: eventUlid,
                eventId: eventId,
            },
            type: "POST",
            success: function (data) {
                if (data.error) {
                    console.error("Error:", data.message);
                } else {
                    var cartItems = JSON.parse(data.message);
                    if (cartItems.length > 0) {
                        var tableHtml = '<table class="table table-responsive table-hover" id="cart_items"><thead><tr>' +
                            '<th>Facilitator Name</th>' +
                            '<th>Item Name</th>' +
                            '<th>Units</th>' +
                            '<th>Charges</th>' +
                            '<th>Added By</th>' +
                            '<th>Action</th>' +
                            '</tr></thead><tbody>';

                        cartItems.forEach(function(item) {
                            tableHtml += '<tr>' +
                                '<td hidden>' + item.id + '</td>' +
                                '<td>' + item.facilitator_name + '</td>' +
                                '<td>' + item.item_name + '</td>' +
                                '<td>' + item.units + '</td>' +
                                '<td>' + item.charges + '</td>' +
                                '<td>' + item.created_by + '</td>' +
                                '<td> <button class="btn btn-mb btn-danger text-white remove-item-btn">' +
                                '<i class="fa fa-shopping-cart" aria-hidden="true"></i>' +
                                '  Remove </button> </td>' +
                                '</tr>';
                        });

                        tableHtml += '</tbody></table>';
                        $('.items-in-cart-list').append(tableHtml);

                        // Attach click event listener to remove buttons
                        $('.remove-item-btn').click(function() {
                            var itemId = $(this).closest('tr').find('td:eq(0)').text();
                            // console.log(itemId);
                            removeCartItem(itemId);
                        });
                    } else {
                        $('.items-in-cart-list').append('<p>No items in the cart</p>');
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('.items-in-cart-list').html('<p>Error fetching cart items</p>');
            }
        });
    });
    function removeCartItem(itemId) {
        var SITEURL = '{{ url('/') }}';
        var eventUlid = '<?=$eventUlid;?>';
        var eventId = '<?=$eventId;?>';

        $.ajax({
            url: SITEURL + "/remove-cart-item/" + eventUlid,
            method: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                "itemId": itemId,
                "eventUlid": eventUlid,
                "eventId": eventId
            },
            success: function (data) {
                if (data.error) {
                    // Handle error scenario
                    console.error("Error:", data.message);
                    displayNotification(data.message, 0);
                } else {
                    displayNotification(data.message, 1);
                    // Reload the page after successful removal
                    setTimeout(function (){
                        location.reload();
                    }, 1500);
                }
            },
            error: function (error) {
                // Handle the error here
            },
            complete: function () {
                console.log("Request completed");
            }
        });
    }

</script>


