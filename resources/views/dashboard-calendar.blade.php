<main>
    <title>{{env('APP_NAME')}} - Dashboard</title>
    {{--<link rel="stylesheet" href="/assets/plugins/full-calendar/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">--}}
    <link rel="stylesheet" href="/assets/plugins/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/fullcalendar.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/toastr.min.css">
    <div class="py-4">
        <div class="dropdown">
            <!-- Trigger the modal with a button -->
            <button class="btn btn-info d-inline-flex align-items-center me-2" id="displayModalBtn" data-toggle="modal" data-target="#modal-notification">
                How do I create an event?
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-xl-12">
            <div class="mb-4">
                <div class="card border-0 shadow">

                    <!-- Notification Modal Content -->
                    <div class="modal fade" id="notification-modal" tabindex="-1" role="dialog" aria-labelledby="notification-modal" aria-hidden="true">
                        <div class="modal-dialog modal-info modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content booking-instruction-modal-custom" style="background-color: #354f9e!important;">
                            {{--<div class="modal-content booking-instruction-modal-custom" >--}}
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header">
                                    <h4 class="modal-title text-gray-200" id="modal-title-notification">How do I schedule an event?</h4>
                                </div>
                                <div class="modal-body text-white">
                                    <div class="py-3">
                                        <ol>
                                            <li>Click on your preferred start date/time on the calendar</li>
                                            <li>Fill in the popup form with your event details</li>
                                            <li>Submit for the requisite approval(s)</li>
                                        </ol>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-danger text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                    <!-- Notification Modal Content -->
                    <div class="modal fade" wire:ignore.self id="modal-booking" tabindex="-1" role="dialog" aria-labelledby="modal-notification" aria-hidden="true">
                        <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header booking-instruction-modal-custom text-center">
                                    <h4 class="modal-title text-gray-200">Schedule an Event</h4>
                                </div>
                                <div class="modal-body">

                                    <div class="col-lg-12 my-3 my-lg-0 bg-white shadow border-0 rounded p-2 p-lg-2">
                                        <p class="text-center h5 text-info">The selected event start date/time is: <span id="selected_start_time">Time</span></p>
                                        @if($venues->isEmpty()) <p class="text-center h4 text-danger">Please add a venue first to proceed</p> @endif
                                        <div class="chart-area" id="eventDiv" @if($venues->isEmpty()) style="display: none !important;" @endif>
                                            {{--<form wire:submit.prevent="submit" autocomplete="off">--}}
                                                <div class="row mb-3 mt-3">
                                                    <div class="col-md-6 mb-1">
                                                        <div class="form-group">
                                                            <label for="title">1. Event Name *</label>
                                                            <input {{--wire:model="title"--}} class="form-control" id="title" type="text" placeholder="Event Name">
                                                        </div>
                                                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                    <div class="col-md-6 mb-1">
                                                        <div class="form-group">
                                                            <label for="purpose">2. Event Purpose</label>
                                                            <textarea class="form-control" placeholder="Purpose..." id="purpose" rows="1" {{--wire:model="purpose"--}}></textarea>
                                                        </div>
                                                        @error('purpose') <span class="text-danger">{{ $message }}</span> @enderror
                                                    </div>
                                                </div>
                                                <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                                <div class="row mb-3 mt-3">
                                                    <div class="col-md-6 mb-1">
                                                        <label for="venue">3. Venue *</label>
                                                        <select class="form-control" id="venue" {{--wire:model="venue"--}}>
                                                            <option selected value="">Select...</option>
                                                            @foreach($venues as $venue)
                                                                <option value="{{$venue->id}}">{{$venue->name.' : '.$venue->venueArea->name}}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('venue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                    <div class="col-md-6 mb-1">
                                                        <label for="vip_present">4. Has VIP</label>
                                                        <div class="form-check">
                                                            <input class="form-check-input border-dark" {{--wire:model="vip_present"--}} type="checkbox" name="vip_present" id="vip_present" value="">
                                                            <label class="form-check-label" for="vip_present">
                                                                Tick here if this event has VIP Guests
                                                            </label>
                                                        </div>
                                                        {{--@if($this->requires_vip)--}}
                                                            <small class="small text-info" id="vip_feedback"></small>
                                                        {{--@endif--}}
                                                        @error('vip_present') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                                <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                                <div class="row mb-3 mt-3">
                                                    <div class="col-md-6 mb-1">
                                                        <div class="form-group">
                                                            <label for="start_date_time">5. Event Start Date and Time *</label>
                                                            <input {{--wire:model="start_date_time"--}} class="form-control border-success" id="start_date_time" type="text" placeholder="Select Date and Time" disabled>
                                                        </div>
                                                        @error('start_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                    <div class="col-md-6 mb-1">
                                                        <div class="form-group">
                                                            <label for="end_date_time">6. Event End Date and Time *</label>
                                                            <input {{--wire:model="end_date_time"--}} class="form-control border-danger" id="end_date_time" type="text" placeholder="Select Date and Time">
                                                        </div>
                                                        @error('end_date_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-6 mb-1">
                                                    <div class="form-group">
                                                        <label for="no_of_attendees">7. Number of Attendees *</label>
                                                        <input {{--wire:model="no_of_attendees"--}} class="form-control" id="no_of_attendees" type="number" min="1" placeholder="No of Attendees">
                                                    </div>
                                                    @error('no_of_attendees') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                                <div class="col-md-6 mb-1">
                                                    <label for="facilitator">8. Facilitator</label>
                                                    <select class="form-control" id="facilitator" {{--wire:model="event_facilitator"--}}>
                                                        <option selected value="">Select...</option>
                                                        @foreach($facilitators as $facilitator)
                                                            <option value="{{$facilitator->id}}">{{$facilitator->name}}</option>
                                                        @endforeach
                                                    </select>
                                                    <small class="small text-info">Select if this event requires facilitation</small>
                                                    @error('facilitator') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                                </div>
                                            </div>
                                            <div role="separator" class="dropdown-divider my-1 border border-1 border-warning"></div>
                                            <div class="row mb-3 mt-3">
                                                <div class="col-md-12 mb-1">
                                                    <div class="form-group">
                                                        <label for="no_of_attendees">9. Facilitator Items</label>
                                                        <div class="ul-custom">
                                                            <ul id="listFacilitatorItems"></ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{--<div class="row mb-3 mt-3">
                                                <div class="col-md-12 mb-1">
                                                    <button type="button" class="btn btn-sm btn-success text-white ms-auto" id="submitEvent">Submit</button>
                                                </div>
                                            </div>--}}
                                            {{--</form>--}}
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    @if($venues->isEmpty())
                                        <button type="button" class="btn btn-sm btn-success text-white" id="submitEvent" disabled>Submit</button>
                                    @else
                                        <button type="button" class="btn btn-sm btn-success text-white " id="submitEvent">Submit</button>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-danger text-white ms-auto" data-bs-dismiss="modal" id="closeBookingModal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                    <!-- Notification Modal Content -->
                    <div class="modal fade" id="event-details-modal" tabindex="-1" role="dialog" aria-labelledby="event-details-modal" aria-hidden="true">
                        <div class="modal-dialog modal-white modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <button type="button" class="btn-close theme-settings-close fs-6 ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                                <div class="modal-header booking-instruction-modal-custom text-center">
                                    <h4 class="modal-title text-gray-200" id="event-details-modal-title"></h4>
                                </div>
                                <div class="modal-body text-white">
                                    <div class="py-3 text-dark h4">
                                        <ol>
                                            <li id="eventStartTime"></li>
                                            <li id="eventEndTime"></li>
                                        </ol>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-danger text-white " id="deleteEvent">Delete</button>
                                    <button type="button" class="btn btn-sm btn-tertiary text-white ms-auto" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End of Modal Content -->

                    <div class="card-body text-center" wire:ignore>
                        <h1>{{env('APP_NAME')}}</h1>
                        <div id='calendar'></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>--}}
    <script src="/assets/plugins/flatpickr/js/flatpickr.js"></script>
    <script src="/assets/plugins/full-calendar/js/jquery.min.js"></script>
    <script src="/assets/plugins/full-calendar/js/moment.min.js"></script>
    <script src="/assets/plugins/full-calendar/js/fullcalendar.js"></script>
    <script src="/assets/plugins/full-calendar/js/toastr.min.js"></script>
    <script>
        flatpickr("#start_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
        });

        flatpickr("#end_date_time", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
        });
    </script>

    <script>
        $(document).ready(function () {

            $("#displayModalBtn").click(function(){
                $('#notification-modal').modal('show');
            });

            $("#vip_present").change(function() {
                if (this.checked) {
                    $("#vip_feedback").html("You are required to upload a list of the VIP guests.");
                }else{
                    $("#vip_feedback").html("");
                }
            });

            $("#facilitator").change(function() {
                var facilitator_id = $("#facilitator").val();
                if(facilitator_id !== ''){
                    // alert(facilitator_id);
                    $.ajax({
                        url: SITEURL + "/fetch-facilitator-items",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            facilitator_id: facilitator_id,
                        },
                        type: "POST",
                        success: function (res) {
                            console.log(res);
                            var listFacilitatorItems = document.getElementById("listFacilitatorItems");
                            document.getElementById("listFacilitatorItems").style.listStyle = "none";
                            listFacilitatorItems.innerHTML = '';
                            // var facilitatorItems = res;

                            res.forEach(function(element) {
                                // listFacilitatorItems
                                // console.log(element);
                                // Your code here, using 'element' to access each element
                                var li = document.createElement('li');
                                var radio = document.createElement('input');

                                radio.type = "checkbox";
                                // radio.name = "items";
                                radio.name = element.name;
                                radio.value = element.units;
                                radio.id = element.id;

                                var label = document.createElement('label');

                                // label.htmlFor = "id";
                                label.htmlFor = element.name;

                                label.appendChild(document.createTextNode("\xa0"+element.name)); // 0xa0 non breaking space in js

                                li.appendChild(radio);
                                li.appendChild(label);
                                listFacilitatorItems.appendChild(li);

                            });
                            var children = listFacilitatorItems.children;
                            fetchRoomCheckboxes(children, facilitator_id);
                        }
                    });
                }
            });

            function fetchRoomCheckboxes(children, facilitator_id){
                var radios = [];
                for (i = 0; i < children.length; i++){
                    var radio = children[i].getElementsByTagName('INPUT')[0];
                    var label = children[i].getElementsByTagName('LABEL')[0];

                    radios.push(radio);
                    radio.addEventListener("change", function(event){
                        // manipulateColumns(event, facilitator_id)
                        // alert('Hit');
                        var target = event.target;
                        if(target.checked == true){
                            console.log(target.id);
                            console.log(target.name);
                        }
                    });
                }
            }

            /*$("#requires_vip").change(function() {
                if(this.checked) {
                    Swal.fire(
                        'Please Note!',
                        'After submitting, you will be redirected to a VIP list upload page',
                        'info'
                    )
                }
            });*/

            var SITEURL = '<?=url('/');?>';

            var calendar = $('#calendar').fullCalendar({
                events: SITEURL + "/fullcalendar",
                // General properties
                defaultView: 'agendaWeek', // agendaDay
                titleFormat: 'ddd, Do MMM YYYY',
                slotDuration: '00:05:00',
                timezone: 'local',
                axisFormat: 'HH:mm',
                displayEventTime: true,
                editable: true,
                allowCalEventOverlap: true,
                selectable: true,
                selectHelper: true,
                // Event properties
                slotEventOverlap: true,
                eventBorderColor: 'white',
                eventTextColor: 'white',
                // eventBackgroundColor: '#ff0000',
                // On rendering all events
                eventRender: function (event, element, view) {
                    // alert(event.title);
                    if (event.allDay === 'true') {
                        event.allDay = true;
                    } else {
                        event.allDay = false;
                    }
                },
                // Selecting an empty slot on the calendar
                select: function (start, end, allDay) {

                    // Begin the form modal -----------------------------------
                    $('#modal-booking').modal('show');
                    $("#start_date_time").val($.fullCalendar.formatDate(start, "DD-MM-Y HH:mm:ss"));
                    $("#selected_start_time").html($.fullCalendar.formatDate(end, "DD-MM-Y HH:mm:ss"));

                    $("#closeBookingModal").click(function(){
                        // calendar.fullCalendar('unselect');
                    });
                    // End the form modal -----------------------------------

                    // var title = prompt('Event Event Title:');
                    // var title = '';
                    // if (title) {
                    $("#submitEvent").click(function(){
                        // start = $.fullCalendar.formatDate(start, "Y-MM-DD");
                        // end = $.fullCalendar.formatDate(end, "Y-MM-DD");

                        $.ajax({
                            url: SITEURL + "/fullcalendarAjax",
                            data: {
                                "_token": "{{ csrf_token() }}",
                                /*title: title,
                                start: start,
                                end: end,*/
                                title:$("#title").val(),
                                purpose: $("#purpose").val(),
                                venue: $("#venue").val(),
                                vip_present: $("#vip_present").val(),
                                start: $("#start_date_time").val(),
                                end: $("#end_date_time").val(),
                                no_of_attendees: $("#no_of_attendees").val(),
                                facilitator_id: $("#facilitator").val(),
                                type: 'add'
                            },
                            type: "POST",
                            success: function (data) {
                                // alert(data);
                                displayMessage("Event Created Successfully");
                                calendar.fullCalendar('renderEvent',
                                    {
                                        id: data.id,
                                        title: title,
                                        start: start,
                                        end: end,
                                        allDay: allDay
                                    },true);
                                calendar.fullCalendar('unselect');
                            }
                        });
                    })
                },
                // Dragging an event
                eventDrop: function (event, delta) {
                    // alert('Dragged');
                    // var start = $.fullCalendar.formatDate(event.start, "Y-MM-DD");
                    var start = $.fullCalendar.formatDate(event.start, "DD-MM-Y HH:mm:ss");
                    // var end = $.fullCalendar.formatDate(event.end, "Y-MM-DD");
                    var end = $.fullCalendar.formatDate(event.end, "DD-MM-Y HH:mm:ss");
                    $.ajax({
                        url: SITEURL + '/fullcalendarAjax',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            title: event.title,
                            start: start,
                            end: end,
                            id: event.id,
                            type: 'update'
                        },
                        type: "POST",
                        success: function (response) {
                            displayMessage("Event Updated Successfully");
                        }
                    });
                },
                // Clicking on an event
                eventClick: function (event) {
                    // alert('Edit feature in progress');
                    $("#eventStartTime").html("Starts: "+$.fullCalendar.formatDate(event.start, "DD-MM-Y HH:mm:ss"));
                    $("#eventEndTime").html("Ends: "+$.fullCalendar.formatDate(event.end, "DD-MM-Y HH:mm:ss"));
                    $("#event-details-modal-title").html(event.title);
                    $('#event-details-modal').modal('show');

                    // var deleteMsg = confirm("Do you really want to delete?");
                    // if (deleteMsg) {
                    $("#deleteEvent").click(function(){
                        var deleteMsg = confirm("Do you really want to delete?");
                        if (deleteMsg) {
                            $.ajax({
                                type: "POST",
                                url: SITEURL + '/fullcalendarAjax',
                                data: {
                                    id: event.id,
                                    type: 'delete'
                                },
                                success: function (response) {
                                    calendar.fullCalendar('removeEvents', event.id);
                                    displayMessage("Event Deleted Successfully");
                                }
                            });
                        }
                    })
                },
                // On mouse hover over an event
                eventMouseover: function( event, jsEvent, view ) {
                    // alert('Mouse');
                },
                // On mouse out of an event
                eventMouseout: function( event, jsEvent, view ) {
                    // alert('Mouse out');
                },
            });
        });

        function displayMessage(message) {
            toastr.success(message, 'Event');
        }
    </script>
</main>
