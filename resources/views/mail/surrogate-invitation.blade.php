<x-mail::message>
# Hi {{ str($user->name)->before(' ') }},

{{ config('app.name') }} has set up a portal account for you. Choose a password, then tell us about yourself in a short questionnaire.

<x-mail::button :url="$invitationUrl">
Get started
</x-mail::button>

This link works for {{ $validDays }} days. After that, use “Forgot password?” on the sign-in page to get a new one.

Warmly,<br>
The {{ config('app.name') }} team

<x-slot:subcopy>
If the button doesn’t work, copy this link into your browser: <span class="break-all">[{{ $invitationUrl }}]({{ $invitationUrl }})</span>
</x-slot:subcopy>
</x-mail::message>
