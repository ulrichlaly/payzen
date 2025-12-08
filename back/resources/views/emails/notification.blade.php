@component('mail::message')
    # {{ $notification->titre }}

    {!! nl2br(e($notification->message)) !!}

    @if (isset($notification->data['action_url']))
        @component('mail::button', ['url' => url($notification->data['action_url'])])
            Voir les détails
        @endcomponent
    @endif

    Cordialement,<br>
    {{ config('app.name') }}

    ---

    @component('mail::subcopy')
        Vous recevez cet email car une action nécessite votre attention.
    @endcomponent
@endcomponent
