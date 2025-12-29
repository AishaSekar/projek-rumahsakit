@extends('template')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h4>Lupa Password</h4>
    <p>Masukkan email kamu, link reset akan dikirim.</p>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <button class="btn btn-primary btn-block">Kirim Link Reset</button>
    </form>
  </div>
</div>
@endsection
