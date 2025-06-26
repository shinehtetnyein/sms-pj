<x-mail::message>
# You've received a new message!

<x-mail::panel>
{{ $bodyMessage }}
</x-mail::panel>

---

**Sender Email:**
{{ $email }}

<x-mail::button :url="'mailto:' . $email">
Reply to {{ $email }}
</x-mail::button>

Thanks,
{{ config('app.name') }}
</x-mail::message>

