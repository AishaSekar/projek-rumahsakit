<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Rumah Sakit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="{{ route('landing') }}">SIRS</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav mr-auto">
      @auth
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('dktr.index') }}">Data Dokter</a></li>
      @endauth
    </ul>

    <ul class="navbar-nav ml-auto">
      @auth
        <li class="nav-item d-flex align-items-center mr-2">
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="foto"
                     style="width:34px;height:34px;border-radius:50%;object-fit:cover;">
            @endif
            <span class="ml-2">{{ auth()->user()->name }}</span>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>

        </li>
      @endauth

      @guest
        <li class="nav-item"><a class="btn btn-primary btn-sm mr-2" href="{{ route('login') }}">Login</a></li>
        <li class="nav-item"><a class="btn btn-outline-primary btn-sm" href="{{ route('register') }}">Register</a></li>
      @endguest
    </ul>
  </div>
</nav>

<div class="container mt-4">
    @if (session('succes'))
        <div class="alert alert-success">{{ session('succes') }}</div>
    @endif
    @if (session('status'))
        <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>
