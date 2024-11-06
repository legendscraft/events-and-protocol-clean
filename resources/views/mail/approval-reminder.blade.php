<x-mail::message>

 # <span style="color: #e03c31; font-weight: bold; font-size: 18px;">Action Required: Pending Event Approval Request </span>

Dear {{ $data['name'] }},

This is a friendly reminder that there is a pending approval request for **{{ $data['event_name'] }}**. Please review the details below and take the necessary action at your earliest convenience.

## Event Details Summary
<table style="width: 100%; border-collapse: collapse;">
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Title</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['title'] }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Start</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['start'] }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">End</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['end'] }}</td>
        </tr>
         <tr>
        <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Duration</th>
        <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['duration'] }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Purpose</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['purpose'] }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Number of Attendees</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['no_of_attendees'] }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">VIP Present</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['vip_present'] ? 'Yes' : 'No' }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">Venue</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['venue_name'] }}</td>
        </tr>
</table>

<br>
<x-mail::button :url="$data['url']"  color="primary">
        Review Event
</x-mail::button>

Warm regards,<br>
{{ config('app.name') }}
</x-mail::message>
