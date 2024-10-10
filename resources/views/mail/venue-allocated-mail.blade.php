<x-mail::message>
# Venue Allocated for Your Event

Dear {{ $event->user->other_names }} {{ $event->user->last_name }},

A venue has been successfully allocated for your upcoming event, **{{ $event->title }}**. Please review the event details below.

## Event Details Summary

<table style="width: 100%; border-collapse: collapse;">
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Title</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $event->title }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Start</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ \Carbon\Carbon::parse($event->start)->format('F j, Y h:i A') }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">End</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ \Carbon\Carbon::parse($event->end)->format('F j, Y h:i A') }}</td>
        </tr>
    <tr>
        <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Number of Attendees</th>
        <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $event->no_of_attendees }}</td>
    </tr>
    <tr>
        <th style="border: 1px solid #dddddd; text-align: left; padding: 8px; background-color: #f4f4f9; font-weight: bold; font-size: 16px; color: #000;">Venue Assigned</th>
        <td style="border: 1px solid #dddddd; text-align: left; padding: 8px; background-color: #f4f4f9; font-weight: bold; font-size: 16px; color: #000;">
            {{ $event->venues ? $event->venues->name : 'No venue assigned' }}
        </td>
    </tr>
</table>

<x-mail::button :url="$event->url" color="primary">
        View Event Details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
