<x-mail::message>
# <span style="color: #dc3545; font-size: 24px;">Your Event Has Been Declined</span>

Dear **{{ $event->user->other_names }},**

We regret to inform you that your event **"{{ $event->title }}"** has been **DECLINED**! <br>
Reviewed & Declined by: <strong>{{ auth()->user()->other_names }}</strong>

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
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px;">Number of Attendees</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px;">{{ $event->no_of_attendees }}</td>
        </tr>
        <tr>
            <th style="border: 1px solid #dddddd; text-align: left; padding: 10px; font-weight: bold;">Venue</th>
            <td style="border: 1px solid #dddddd; text-align: left; padding: 10px; font-weight: bold;">
                {{ $event->venues ? $event->venues->name : 'No venue' }}
            </td>
        </tr>
</table>

<x-mail::button :url="route('home')" color="primary">
        View Event Details
</x-mail::button>

If you have any questions, feel free to contact us at **[support@strathmore.edu](mailto:support@strathmore.edu)**

Best regards,<br>
{{ config('app.name') }}
</x-mail::message>
