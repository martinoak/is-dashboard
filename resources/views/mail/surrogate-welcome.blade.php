<x-mail::message>
# Hi {{ str($user->name)->before(' ') }},

Thank you for creating your {{ config('app.name') }} account. The first step towards helping a lovely couple is a short questionnaire about you.

<x-mail::button :url="$questionnaireUrl">
Fill in the questionnaire
</x-mail::button>

You may be asked to sign in first.

Warmly,<br>
The {{ config('app.name') }} team

<x-slot:subcopy>
If the button doesn’t work, copy this link into your browser: <span class="break-all">[{{ $questionnaireUrl }}]({{ $questionnaireUrl }})</span>
</x-slot:subcopy>
</x-mail::message>
