<x-mail::message>
# Hi {{ str($user->name)->before(' ') }},

We received a request to reset the password for your {{ config('app.name') }} account.

<x-mail::button :url="$resetUrl">
Choose a new password
</x-mail::button>

This link expires in {{ $expiresInMinutes }} minutes. If you didn’t ask for a new password, you can ignore this email — your current password stays the same.

Warmly,<br>
The {{ config('app.name') }} team

<x-slot:subcopy>
If the button doesn’t work, copy this link into your browser: <span class="break-all">[{{ $resetUrl }}]({{ $resetUrl }})</span>
</x-slot:subcopy>
</x-mail::message>
