@component('mail::message')
# {{ $notification->titre }}

{!! $notification->message !!}

Cordialement,<br>
{{ config('app.name') }}

---

@component('mail::subcopy')
Vous recevez cet email car une action nécessite votre attention.
@endcomponent
@endcomponent
