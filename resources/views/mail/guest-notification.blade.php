<x-mail::message>
# Event Registration Confirmation

Dear {{ $event_guest->first_name }},

Thank you for registering for the event **{{ $event->title }}**. We are excited to have you with us.

Please find your receipt details attached below.

**Guest Details:**
- **Name:** {{ $event_guest->first_name }} {{ $event_guest->last_name }}
- **Email:** {{ $event_guest->email }}
- **Phone Number:** {{ $event_guest->phone }}
- **VIP Status:** {{ $event_guest->is_vip ? 'Yes' : 'No' }}
- **Receipt Number:** {{ "CEMS-".$event_guest->id }}

@if($payment)
**Payment Details:**
- **Amount:** {{ number_format($payment->amount, 2) }}
- **Status:** {{ ucfirst($payment->status) }}
- **Reference:** {{ $payment->reference_code ?? "N/A" }}
- **Payment Date:** {{ date('j M, Y H:i', strtotime($payment->created_at)) }}
@endif

**Event Details:**
- **Title:** {{ $event->title }}
- **Event Start Date:** {{ date('j M, Y H:i', strtotime($event->start)) }}
- **Event End Date:** {{ date('j M, Y H:i', strtotime($event->end)) }}

<x-mail::button :url="route('guest.events.show', ['id' => $event->id])">
View Event Details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
