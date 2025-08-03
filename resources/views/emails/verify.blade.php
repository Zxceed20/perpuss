<x-mail::message>
# Introduction

@component('mail::message')
# Selamat Datang di MyWebsite!

Halo **{{ $user->name }}**,  
Terima kasih telah mendaftar di platform kami. Silakan klik tombol di bawah ini untuk memverifikasi email kamu:

@component('mail::button', ['url' => $url])
Verifikasi Sekarang
@endcomponent

Jika kamu tidak merasa membuat akun, abaikan saja email ini.

Terima kasih telah bergabung dengan kami!  
Salam hangat,  
**MyWebsite Team**
@endcomponent


<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
