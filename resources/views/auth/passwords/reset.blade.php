@extends('template')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h4>Atur Ulang Password</h4>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf
      <input type="hidden" name="token" value="{{ $token }}">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required value="{{ request('email') }}">
      </div>
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
      </div>
      <button class="btn btn-primary btn-block">Simpan Password</button>
    </form>
  </div>
</div>
@endsection
