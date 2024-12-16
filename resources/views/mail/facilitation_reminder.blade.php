<x-mail::message>

# <span style="color: #e03c31; font-weight: bold; font-size: 18px;">Upcoming Recurring Event Reminder</span>

Dear {{ $event->user->other_names }} {{ $event->user->last_name }},

We’re reaching out to remind you of an upcoming recurring event, **{{ $event->title }}**. We appreciate your commitment to facilitating this event and look forward to its continued success.

To view additional details, please use the button below.

<x-mail::button :url="url('/event-approval/' . $event->ulid)">
View Event Details
</x-mail::button>

Thank you for your dedication and support!

Warm regards,<br>
{{ config('app.name') }}
</x-mail::message>
