@extends('template')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <h3 class="mb-3">Registrasi</h3>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ url('/register') }}" enctype="multipart/form-data">
      @csrf
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Nama Lengkap</label>
          <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="form-group col-md-6">
          <label>Username</label>
          <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
        </div>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group col-md-6">
          <label>Konfirmasi Password</label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>
      </div>
      <button class="btn btn-primary btn-block">Daftar</button>
    </form>
  </div>
</div>
@endsection
