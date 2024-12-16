<x-mail::message>

# <span style="color: green; font-weight: bold; font-size: 18px;">Event Successfully Approved at {{ $data['approval_level'] }} Stage </span>

Dear {{$data['name']}},

Your event request has successfully passed the **{{ $data['approval_level'] }}** stage.

@if (!empty($data['pending_approval_levels']))
<p style="margin-top: 16px; font-size: 16px;">
The following approval stages are still pending:
<strong>{{ implode(', ', $data['pending_approval_levels']) }}.</strong>
</p>
@else
<p style="margin-top: 16px; font-size: 16px;">All approval stages are complete.</p>
@endif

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

<x-mail::button :url="$data['url']"  color="primary">
Check Approval Progress
</x-mail::button>

Warm regards,<br>
 {{ config('app.name') }}
</x-mail::message>
