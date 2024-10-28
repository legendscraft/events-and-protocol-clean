<x-mail::message>
    # Event Modification Notification

    Dear {{ $data['name'] }},

    Your event **{{ $data['event_name'] }}** has been modified and resubmitted for approval.

    ## Event Details Summary

    <x-mail::button :url="$data['url']"  color="primary">
        View Approval Progress
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>
