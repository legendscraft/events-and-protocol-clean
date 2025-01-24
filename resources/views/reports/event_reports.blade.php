@extends('reports.pdf-layout')
@section('title')
    {{ $title }} for the Year: {{ $year }}
@endsection
@section('content')
    <div style="margin-left: 7rem; margin-top: 7rem; width: 50%; padding: 1.5rem">
        <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/'.$image_path))); ?>" width="400" style="page-break-after: always; margin-left: 2rem;" alt="strathmore-logo">
    </div>

    <div style="page-break-after: always; padding: 4rem; text-align: center">
        <h1 style="margin-left: 2rem;">{{ $title }}</h1>

        <p>Downloaded on {{ date("d/m/Y") }}</p>

    </div>

    {{-- Start Events per department --}}
    <h1> Total Number of Events per department</h1>
    @if(count($departmentEvents) > 0)
        <table class="data-table" style="page-break-after: always;">
            <thead>
            <tr>
                <th>#</th>
                <th>Departments</th>
                <th>Event Count</th>
                <th>Event Titles</th>
            </tr>
            </thead>
            <tbody>
            @foreach($departmentEvents as $k => $departmentEvent)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $departmentEvent->dept_abbr }}</td>
                    <td>{{ $departmentEvent->event_count }}</td>
                    <td>
                        {{-- Retrieve unique event titles for the department and join them with a comma --}}
                        {{ $departmentEvent->events->unique('title')->implode('title', ', ') }}
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            No data available
        </div>
    @endif
    {{-- End Events per department --}}


    {{--    Start Events per Venue--}}

    <h1>Total Number of Events per Venue</h1>
    @if(count($venueEvents) > 0)

        <table class="data-table" style="page-break-after: always;">
            <thead>
            <tr>
                <th>#</th>
                <th>Venues</th>
                <th>Event Count</th>
            </tr>
            </thead>
            <tbody>
            @foreach($venueEvents as $k=>$venueEvent)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $venueEvent?->venue_name }}</td>
                    <td>{{ $venueEvent?->event_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            No data available
        </div>
    @endif
    {{--    End Events per depertment--}}

    {{--    Start Events Type--}}
    <h1>Total Number of Internal and External Events</h1>
    @if(count($eventTypes) > 0)

        <table class="data-table" style="page-break-after: always;">
            <thead>
            <tr>
                <th>#</th>
                <!-- <th>Event</th> -->
                <th>Internal and External Events</th>
                <th>Campus Name</th>
                <th>Event Count</th>
            </tr>
            </thead>
            <tbody>
            @foreach($eventTypes as $k=>$eventType)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $eventType?->event_type }}</td>
                    <td>{{ $eventType?->campus_name }}</td>
                    <td>{{ $eventType?->event_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            No data available
        </div>
    @endif
    {{--    End Events Type--}}

    {{--    Start Approved and Unapproved--}}
    <h1>Total Number of Approved and Unapproved Events</h1>
    @if(count($approvedVsUnapprovedEvents) > 0)

        <table class="data-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Approved & Unapproved Events</th>
                <th>Event Count</th>
            </tr>
            </thead>
            <tbody>
            @foreach($approvedVsUnapprovedEvents as $k=>$approval_status)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $approval_status->approval_status }}</td>
                    <td>{{ $approval_status->event_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            No data available
        </div>
    @endif
    {{--    End Approved and Unapproved  --}}

    <!-- Guests per Event -->

    <div style="page-break-before: always;"></div> <!-- Add page break before Guests per Event table -->

    <h1>Total Number of Guests per Event</h1>
    @if(count($eventGuests) > 0)

        <table class="data-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Event Title</th>
                <th>Event Venue</th>
                <th>Event Start Date</th>
                <th>Event End Date</th>
                <th>No of Guests</th>
            </tr>
            </thead>
            <tbody>
            @foreach($eventGuests as $k=>$eventGuest)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $eventGuest?->event_title }}</td>
                    <td>{{ $eventGuest?->venue_name }}</td>
                    <td>{{ $eventGuest?->start }}</td>
                    <td>{{ $eventGuest?->end }}</td>
                    <td>{{ $eventGuest?->guest_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            No data available
        </div>
    @endif
    <!-- {{--    End Guests per Event--}} -->

        <!-- most used facilitator items -->

        <div style="page-break-before: always;"></div> <!-- Add page break before Guests per Event table -->

<h1>Number of Facilitators per Event</h1>
@if(count($eventFacilitators) > 0)
    <table class="data-table">
        <thead>
        <tr>
            <th>#</th>
            <th>Event Title</th>
            <th>Total Count</th>
            <th>Facilitator Names</th>
        </tr>
        </thead>
        <tbody>
        @foreach($eventFacilitators as $k => $eventFacilitator)
            <tr>
                <td>{{ ++$k }}</td>
                <td>{{ $eventFacilitator->event_title }}</td>
                <td>{{ $eventFacilitator->facilitator_count }}</td>
                <td>{{ $eventFacilitator->names }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <div class="alert alert-warning">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        No data available
    </div>
@endif

    <!-- most used facilitator items -->

    <div style="page-break-before: always;"></div> <!-- Add page break before Guests per Event table -->

    <h1>Facilitator Items Requested Most Frequently</h1>
    @if(count($mostRequestedItems) > 0)

        <table class="data-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Facilitator Name</th>
                <th>Facilitator Item Name</th>
                <th>Total Count</th>
            </tr>
            </thead>
            <tbody>
            @foreach($mostRequestedItems as $k=>$mostRequestedItem)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $mostRequestedItem?->facilitator_name }}</td>
                    <td>{{ $mostRequestedItem?->facilitator_item_name }}</td>
                    <td>{{ $mostRequestedItem?->usage_count }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-warning">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            No data available
        </div>
    @endif
    <!-- {{--    End  most used facilitator items --}} -->

@endsection
