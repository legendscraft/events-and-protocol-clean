<x-mail::message>

# <span style="color: #e03c31; font-size: 20px; font-weight: bold;">Approval Request: Venue Confirmation Needed</span>

Dear {{ $data['name'] }},

You're listed as a venue approver for the upcoming event: **<span style="color: #1e2a78;">{{ $data['event_name'] }}</span>**

We’d really appreciate it if you could take a moment to review and confirm the venue details. Here's a quick summary of the event:

---
## Event Details Summary
<table style="width: 100%; border-collapse: collapse; font-size: 14px;">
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
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">No. of Attendees</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['no_of_attendees'] }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px;">VIP Present</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px;">{{ $data['event_details']['vip_present'] ? 'Yes' : 'No' }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 8px; background-color: #f9f2f2;">Venue</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 8px; background-color: #f9f2f2;">
                <strong style="color: #e03c31;">{{ $data['event_details']['venue_name'] }}</strong>
            </td>
        </tr>
</table>

---

We appreciate your timely attention to this request.

<x-mail::button :url="$data['url']" color="primary">
        Review & Approve Venue
</x-mail::button>

Warm regards, <br>
{{ config('app.name') }}

</x-mail::message>
