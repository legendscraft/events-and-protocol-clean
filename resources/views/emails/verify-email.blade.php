<x-mail::message>
# Email Verification Required

You have requested to verify your email address to register for the event **{{ $event->title }}**. Please click the button below to confirm your email and proceed with the registration.

<x-mail::button :url="$verificationUrl">
Verify Email
</x-mail::button>

If you did not request this verification, please ignore this email.

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
