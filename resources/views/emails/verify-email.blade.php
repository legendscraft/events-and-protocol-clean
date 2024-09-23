<x-mail::message>
# Email Verification Required

You have requested to verify your email address to register for the event **{{ $event->title }}**. Please click the button below to confirm your email and proceed with the registration.

<div style="background-color: #6eff81; padding: 10px; border-radius: 4px; margin-bottom: 10px;">
<strong>Steps to Complete Your Registration:</strong>
<ol style="margin: 0; padding-left: 15px; color: #006400;">
<li style="margin-bottom: 5px;">After verifying your email, you will be redirected back to the Registration page.</li>
<li style="margin-bottom: 5px;">Click the <strong>Register</strong> button again.</li>
<li style="margin-bottom: 5px;">Enter your <strong>verified email address</strong> and click <strong>Verify</strong>.</li>
<li>Proceed to complete your event registration.</li>
</ol>
</div>


<x-mail::button :url="$verificationUrl">
Verify Email
</x-mail::button>

If you did not request this verification, please ignore this email.

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
