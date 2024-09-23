<html>
<head>
    <title>{{env('APP_NAME')}} - Calendar</title>
    {{--<link rel="stylesheet" href="/assets/plugins/full-calendar/css/bootstrap.min.css">--}}
    {{--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">--}}
    <link rel="stylesheet" href="/assets/plugins/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/fullcalendar.css">
    <link rel="stylesheet" href="/assets/plugins/full-calendar/css/toastr.min.css">
</head>
<body>
<div class="row">
    <div class="col-12 col-xl-12">
        <div class="mb-4">
            <div class="card border-0 shadow">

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
                                <a href="#" type="button" class="btn btn-sm btn-success text-white " id="viewEvent">Register for this Event</a>
                                <button type="button" class="btn btn-sm btn-tertiary text-white ms-auto" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End of Modal Content -->

                <div class="card-body text-center">
                    <h1><a href="{{url('/')}}">{{env('APP_NAME')}}</a></h1>
                    <div id='calendar'></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>

{{--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>--}}
<script src="/assets/plugins/flatpickr/js/flatpickr.js"></script>
<script src="/assets/plugins/full-calendar/js/jquery.min.js"></script>
<script src="/assets/plugins/full-calendar/js/moment.min.js"></script>
<script src="/assets/plugins/full-calendar/js/fullcalendar.js"></script>
<script src="/assets/plugins/full-calendar/js/toastr.min.js"></script>

<script>
    $(document).ready(function () {
        var SITEURL = '<?=url('/');?>';

        var calendar = $('#calendar').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            defaultView: 'month', // Set the default view to 'agendaWeek'
            events: SITEURL + "/guest/calendar/events",
            // General properties
            titleFormat: 'ddd, Do MMM YYYY',
            slotDuration: '00:05:00',
            timezone: 'local',
            axisFormat: 'HH:mm',
            displayEventTime: true,
            editable: true,
            allDaySlot: false,
            selectable: true,
            selectHelper: true,
            // Event properties
            eventBorderColor: 'white',
            eventTextColor: 'white',
            // eventBackgroundColor: '#ff0000',
            // On rendering all events
            eventRender: function (event, element, view) {
                if (event.allDay === 'true') {
                    event.allDay = true;
                } else {
                    event.allDay = false;
                }
            },

            // Clicking on an event
            eventClick: function (event) {
                $("#eventStartTime").html("Starts: "+$.fullCalendar.formatDate(event.start, "DD-MM-Y HH:mm:ss"));
                $("#eventEndTime").html("Ends: "+$.fullCalendar.formatDate(event.end, "DD-MM-Y HH:mm:ss"));
                $("#event-details-modal-title").html(event.title);
                $("#viewEvent").attr('href', `/guest/events/${event.id}`);
                $('#event-details-modal').modal('show');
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
</html>
