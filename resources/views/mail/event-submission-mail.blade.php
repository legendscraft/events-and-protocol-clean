<x-mail::message>
# <span style="color: #28a745; font-size: 24px;">Event Submission Successful</span>

Dear **{{ $event->user->other_names }},**

Your event **"{{ $event->title }}"** has been successfully submitted. Since you have chosen a venue that **does not require approval**, your event is now **visible on the calendar**.

## Event Details:
<table style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">Title</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">{{ $event->title }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">Start</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">
                {{ \Carbon\Carbon::parse($event->start)->format('F j, Y h:i A') }}
            </td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">End</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">
                {{ \Carbon\Carbon::parse($event->end)->format('F j, Y h:i A') }}
            </td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">Purpose</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">{{ $event->purpose }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">Number of Attendees</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">{{ $event->no_of_attendees }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">VIP Present</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">
                {{ $event->vip_present ? 'Yes' : 'No' }}
            </td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px; font-weight: bold;">Venue</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px; font-weight: bold;">
                {{ $event->venues ? $event->venues->name : 'Not Assigned' }}
            </td>
        </tr>
</table>

<x-mail::button :url="url('/dashboard')" color="success">
        View Event on Calendar
</x-mail::button>

If you have any questions, feel free to contact us at **[support@strathmore.edu](mailto:support@strathmore.edu)**

Best regards,<br>
**{{ config('app.name') }}**
</x-mail::message>
