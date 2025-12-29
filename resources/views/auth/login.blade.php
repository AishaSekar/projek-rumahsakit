@extends('template')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3 class="mb-3">Login</h3>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
      @csrf
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" value="{{ old('username') }}" class="form-control" required autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group form-check">
        <input type="checkbox" class="form-check-input" name="remember" id="remember">
        <label for="remember" class="form-check-label">Ingat saya</label>
      </div>
      <button class="btn btn-primary btn-block">Masuk</button>
      <div class="text-right mt-2">
        <a href="{{ route('password.request') }}">Lupa password?</a>
      </div>
    </form>
  </div>
</div>
@if(session('success'))
    <div style="background-color: #d4edda; padding: 10px; border-radius: 5px; margin-bottom: 10px; color: #155724;">
        {{ session('success') }}
    </div>
@endif

@endsection
