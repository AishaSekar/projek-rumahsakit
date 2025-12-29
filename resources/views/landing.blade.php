@extends('template')

@section('content')
<div class="jumbotron text-center">
    <h1 class="display-4">Sistem Informasi Rumah Sakit</h1>
    <p class="lead">Silakan login untuk mengakses dashboard dan fitur data dokter.</p>
    <hr class="my-4">
    <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Login</a>
    <a class="btn btn-outline-primary btn-lg" href="{{ route('register') }}">Register</a>
</div>
@endsection
