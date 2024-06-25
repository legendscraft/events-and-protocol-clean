<x-mail::message>
# Verify Your Email

Please click the link below to verify your email:

<x-mail::button :url="$verificationUrl">
Verify Email
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
