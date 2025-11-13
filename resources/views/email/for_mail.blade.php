@component('mail::message')
hi: {{ $user->name }}. forget password?
<h1>it happing </h1>
@component('mail::button', ['url' => url('reset/' . $user->remember_token)])
Reset your password
@endcomponent
thanks, </br>
{{ config('app.name') }}
@endcomponent
