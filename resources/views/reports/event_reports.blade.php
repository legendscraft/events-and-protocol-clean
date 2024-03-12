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
    <h1>Events count per department</h1>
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
                        {{-- Retrieve unique event titles for the department --}}
                        @foreach($departmentEvent->events->unique('title') as $event)
                            {{ $event->title }}<br>
                        @endforeach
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

    <h1>Events count per Venue</h1>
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
    <h1>Events count per Internal & External</h1>
    @if(count($eventTypes) > 0)

        <table class="data-table" style="page-break-after: always;">
            <thead>
            <tr>
                <th>#</th>
                <th>Internal and External Events</th>
                <th>Event Count</th>
            </tr>
            </thead>
            <tbody>
            @foreach($eventTypes as $k=>$eventType)
                <tr>
                    <td>{{ ++$k }}</td>
                    <td>{{ $eventType?->event_type }}</td>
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
    <h1>Events count per Approved & Unapproved</h1>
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

@endsection



