@extends('layouts.app')
@section('content')
<h2 class="text-center mb-4 fw-bold">Beranda</h2>
<p class="text-center text-muted">Selamat datang di portofolio saya</p>

<div class="text-center">
    <img src="{{ asset('images/profile.png') }}" class="rounded-circle shadow-sm mb-3" style="width:180px; height:180px; object-fit:cover;">
    <p class="lead">Halo! Saya Muhamad Rofi Nurdin, mahasiswa TI yang senang belajar teknologi, membangun aplikasi, dan mengeksplor hal baru.</p>
</div>
@endsection
