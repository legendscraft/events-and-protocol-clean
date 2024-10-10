<x-mail::message>

# <span style="color: #28a745; font-size: 18px; font-weight: bold;">Confirmation Required: Your Event Approval</span>

Your event **{{ $data['event_name'] }}** has successfully passed all approval levels. Please review the details of your event and confirm .

 Event Details Summary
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

 Please confirm  by clicking the button below.

<x-mail::button :url="$data['url']"  color="primary">
        Review Event
</x-mail::button>


Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
