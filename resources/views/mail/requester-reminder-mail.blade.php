<x-mail::message>

# <span style="color: #e03c31; font-weight: bold; font-size: 18px;">Reminder: Confirm Your Event </span>

Dear {{ $event->user->other_names }} {{ $event->user->last_name }},

This is a reminder to confirm your event **{{ $event->title }}**.

@if($hoursLeft === 4)
You have only **4 hours left** to confirm your event. If no action is taken within this time, your event will be **deleted from the system**.
@else
You have **{{ $hoursLeft }} hours** left to confirm your event.
@endif

<x-mail::button :url="url('/event-approval/' . $event->ulid)">
 Confirm Event
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>


