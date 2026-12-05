<x-mail::message>
# Hello {{ $recipientName }}!

This is a test email from **{{ config('app.name') }}**.

If you are reading this, mail delivery is working.

Sent at: {{ $sentAt }}

<x-mail::button :url="url('/')">
Visit {{ config('app.name') }}
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
