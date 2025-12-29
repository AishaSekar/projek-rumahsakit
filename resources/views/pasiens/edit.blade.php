<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Pasien - Medical Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
        }
        .navbar-brand span {
            color: #0d6efd;
        }
        .btn-logout {
            background: linear-gradient(90deg, #dc3545, #c82333);
            color: white;
            border-radius: 6px;
            padding: 6px 16px;
            border: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background: linear-gradient(90deg, #c82333, #a71e2a);
            transform: translateY(-2px);
            color: white;
        }
        .dropdown-menu {
            background-color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: none;
            border-radius: 8px;
        }
        .main-content {
            padding-top: 100px;
            min-height: 100vh;
            padding-bottom: 50px;
        }
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 30px;
            margin-bottom: 30px;
        }
        .form-card h2 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group strong {
            color: #2c3e50;
            font-weight: 600;
        }
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .page-header h2 {
            color: white;
            margin: 0;
            font-weight: 600;
        }
        .patient-info {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .patient-info h5 {
            margin: 0;
            font-weight: 600;
        }
        .user-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #2c3e50;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        .user-info strong {
            color: #495057;
        }
        .user-option-card {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .user-option-card.active {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }
        .user-fields {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }
        .user-fields.active {
            display: block;
            animation: fadeInDown 0.5s ease;
        }
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .current-age {
            color: #667eea;
            font-weight: 600;
            margin-top: 5px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        @auth
        <div class="container">
            <a class="navbar-brand" href="#">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                    <path d="M12 2L13.09 8.26L20 9L13.09 9.74L12 16L10.91 9.74L4 9L10.91 8.26L12 2Z" fill="#0d6efd"/>
                </svg>
                <span>Medical.</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    
                    @if(Auth::user()->role == 'user')
                        <!-- Menu untuk User -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.user.index') }}">Buat Kunjungan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @elseif(Auth::user()->role == 'operator')
                        <!-- Menu untuk Operator -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.operator.index') }}">Proses Kunjungan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('dktr.index') }}">Data Dokter</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('ruangan.index') }}">Data Ruangan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pasiens.index') }}">Data Pasien</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @elseif(Auth::user()->role == 'dokter')
                        <!-- Menu untuk Dokter -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('kunjungan.dokter.index') }}">Proses Kunjungan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.edit') }}">Profile</a></li>
                    @endif
                </ul>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <svg width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right me-1" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                            <path fill-rule="evenodd" d="m15.854 8.354-3-3a.5.5 0 0 0-.708-.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708z"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
        @endauth
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h2>Edit Data Pasien</h2>
                <a class="btn btn-secondary" href="{{ route('pasiens.index') }}">
                    <svg width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Patient Info Header -->
                    <div class="patient-info">
                        <h5>Edit: {{ $pasien->namaPasien }} ({{ $pasien->nomorPasien }})</h5>
                    </div>

                    <!-- Current User Info -->
                    @if($pasien->user)
                    <div class="user-info">
                        <strong>User Terkait:</strong> {{ $pasien->user->name }} ({{ $pasien->user->username }}) - {{ $pasien->user->email }}
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> Ada masalah dengan input Anda.<br><br>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="form-card">
                        <form action="{{ route('pasiens.update', $pasien->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- User Selection Options -->
                            <div class="mb-4">
                                <strong>Pilihan User Account:</strong>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="user-option-card" id="existingUserCard">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="user_option" id="existingUser" value="existing" {{ old('user_option', 'existing') == 'existing' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="existingUser">
                                                    <strong>Gunakan User yang Sudah Ada</strong>
                                                </label>
                                            </div>
                                            <div class="user-fields" id="existingUserFields">
                                                <div class="form-group">
                                                    <strong>Pilih User:</strong>
                                                    <select class="form-select" name="user_id" id="userSelect">
                                                        <option value=""> - Pilih User - </option>
                                                        @foreach($availableUsers as $user)
                                                            <option value="{{ $user->id }}" {{ old('user_id', $pasien->user_id) == $user->id ? 'selected' : '' }}>
                                                                {{ $user->name }} ({{ $user->username }}) - {{ $user->email }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="user-option-card" id="newUserCard">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="user_option" id="newUser" value="new" {{ old('user_option') == 'new' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="newUser">
                                                    <strong>Buat User Baru</strong>
                                                </label>
                                            </div>
                                            <div class="user-fields" id="newUserFields">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <strong>Username:</strong>
                                                            <input type="text" name="username" class="form-control" value="{{ old('username', $pasien->user ? $pasien->user->username : '') }}" placeholder="Username">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <strong>Email:</strong>
                                                            <input type="email" name="email" class="form-control" value="{{ old('email', $pasien->user ? $pasien->user->email : '') }}" placeholder="Email">
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <strong>Password:</strong>
                                                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                                                            <small class="text-muted">Minimal 8 karakter. Kosongkan jika tidak ingin mengubah.</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Patient Data Form -->
                            <h4 class="mb-3 text-center" style="color: #2c3e50;">Data Pasien</h4>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Nomor Pasien:</strong>
                                        <input type="text" name="nomorPasien" class="form-control" value="{{ old('nomorPasien', $pasien->nomorPasien) }}" placeholder="Nomor Pasien" readonly>
                                        <small class="text-muted">Nomor pasien tidak dapat diubah</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Nama Pasien:</strong>
                                        <input type="text" name="namaPasien" class="form-control" value="{{ old('namaPasien', $pasien->namaPasien) }}" placeholder="Nama Pasien">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Tanggal Lahir:</strong>
                                        <input type="date" class="form-control" name="tanggalLahir" value="{{ old('tanggalLahir', $pasien->tanggalLahir) }}" id="tanggalLahir">
                                        <div class="current-age" id="currentAge">
                                            Usia saat ini: {{ $pasien->usiaPasien }} tahun
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Jenis Kelamin:</strong>
                                        <select class="form-select" name="jenisKelamin">
                                            <option value=""> - Pilih Jenis Kelamin - </option>
                                            <option value="Laki-laki" {{ old('jenisKelamin', $pasien->jenisKelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="Perempuan" {{ old('jenisKelamin', $pasien->jenisKelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <strong>Alamat Pasien:</strong>
                                        <textarea name="alamatPasien" class="form-control" rows="3" placeholder="Alamat Lengkap">{{ old('alamatPasien', $pasien->alamatPasien) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Kota Pasien:</strong>
                                        <input type="text" name="kotaPasien" class="form-control" value="{{ old('kotaPasien', $pasien->kotaPasien) }}" placeholder="Kota">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Usia Pasien (tahun):</strong>
                                        <input type="number" name="usiaPasien" class="form-control" value="{{ old('usiaPasien', $pasien->usiaPasien) }}" placeholder="Usia" readonly>
                                        <small class="text-muted">Usia akan dihitung otomatis dari tanggal lahir</small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary px-5">
                                    <svg width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise me-2" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                        <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z"/>
                                    </svg>
                                    Update Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const existingUserRadio = document.getElementById('existingUser');
        const newUserRadio = document.getElementById('newUser');
        const existingUserCard = document.getElementById('existingUserCard');
        const newUserCard = document.getElementById('newUserCard');
        const existingUserFields = document.getElementById('existingUserFields');
        const newUserFields = document.getElementById('newUserFields');
        const tanggalLahirInput = document.getElementById('tanggalLahir');
        const currentAgeDiv = document.getElementById('currentAge');
        
        // Function to update user option display
        function updateUserOption() {
            if (existingUserRadio.checked) {
                existingUserCard.classList.add('active');
                newUserCard.classList.remove('active');
                existingUserFields.classList.add('active');
                newUserFields.classList.remove('active');
            } else if (newUserRadio.checked) {
                newUserCard.classList.add('active');
                existingUserCard.classList.remove('active');
                newUserFields.classList.add('active');
                existingUserFields.classList.remove('active');
            }
        }
        
        // Function to calculate age from birth date
        function calculateAge(birthDate) {
            const today = new Date();
            const birth = new Date(birthDate);
            let age = today.getFullYear() - birth.getFullYear();
            const monthDiff = today.getMonth() - birth.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                age--;
            }
            
            return age;
        }
        
        // Function to update age display
        function updateAge() {
            if (tanggalLahirInput.value) {
                const age = calculateAge(tanggalLahirInput.value);
                currentAgeDiv.textContent = `Usia akan menjadi: ${age} tahun`;
                
                // Update the hidden usia field if it exists
                const usiaInput = document.querySelector('input[name="usiaPasien"]');
                if (usiaInput) {
                    usiaInput.value = age;
                }
            }
        }
        
        // Event listeners
        existingUserRadio.addEventListener('change', updateUserOption);
        newUserRadio.addEventListener('change', updateUserOption);
        tanggalLahirInput.addEventListener('change', updateAge);
        
        // Initialize display
        updateUserOption();
        
        // Interactive effects
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(function(link) {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.transition = 'all 0.3s ease';
            });
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Form validation
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input[required], select[required]');
        
        inputs.forEach(function(input) {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.style.borderColor = '#dc3545';
                } else {
                    this.style.borderColor = '#28a745';
                }
            });
        });

        // Auto-sync nama pasien with user name when creating new user
        const namaPasienInput = document.querySelector('input[name="namaPasien"]');
        if (namaPasienInput) {
            namaPasienInput.addEventListener('input', function() {
                // Update displayed current user info if needed
                const userInfo = document.querySelector('.user-info');
                if (userInfo && newUserRadio.checked) {
                    const currentInfo = userInfo.innerHTML;
                    // Could update display here if needed
                }
            });
        }

        // Real-time validation for birth date
        tanggalLahirInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            
            if (selectedDate >= today) {
                this.style.borderColor = '#dc3545';
                this.setCustomValidity('Tanggal lahir harus sebelum hari ini');
            } else {
                this.style.borderColor = '#28a745';
                this.setCustomValidity('');
            }
        });

        // Animate patient info header
        const patientInfo = document.querySelector('.patient-info');
        if (patientInfo) {
            patientInfo.style.animation = 'fadeInDown 0.8s ease-out';
        }
    });
    </script>
</body>
</html>