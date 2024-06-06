<x-mail::message>
# Event Participation Notification

Dear {{$data['name']}},

 We are pleased to inform you that your items have been selected for the upcoming event **{{$data['event_name']}}**. Please find the details below:


 ## Event Details Summary

<x-mail::button :url="$data['url']" color="success">
        Review Event
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
