<x-mail::message>
# Event Approval Submission

Dear {{ $data['name'] }},

Thank you for submitting your event **{{ $data['event_name'] }}** for approval. Below is a summary of the event's details:

## Event Details Summary
    @if(isset($data['event_details']))
        <table style="width: 100%; border-collapse: collapse;">
            @foreach([
                'Title' => 'title',
                'Start' => 'start',
                'End' => 'end',
                'Duration' => 'duration',
                'Purpose' => 'purpose',
                'Number of Attendees' => 'no_of_attendees',
                'VIP Present' => 'vip_present',
                'Venue' => 'venue_name'
            ] as $label => $key)
                @if(isset($data['event_details'][$key]))
                    <tr>
                        <th style="border: 1px solid #ddd; text-align: left; padding: 8px;">{{ $label }}</th>
                        <td style="border: 1px solid #ddd; text-align: left; padding: 8px;">
                            {{ $key === 'vip_present' ? ($data['event_details'][$key] ? 'Yes' : 'No') : $data['event_details'][$key] }}
                        </td>
                    </tr>
                @endif
            @endforeach
        </table>
    @endif

    <br>

## Stay Updated!
Keep track of your event’s approval status. Click the button below to view your progress:

<x-mail::button :url="$data['url']" color="primary">
        View Approval Progress
</x-mail::button>

Warm regards,
{{ config('app.name') }}

</x-mail::message>
