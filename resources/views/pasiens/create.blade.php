<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien Baru - Medical Dashboard</title>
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
        .user-option-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            
        }
        .user-option-card.selected {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
        }
        .user-option-card h5 {
            color: black;
            margin-bottom: 15px;
        }
        .auto-generated {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        .user-info {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: #2c3e50;
            padding: 8px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-top: 5px;
            display: inline-block;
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
                <h2>Tambah Pasien Baru</h2>
                <a class="btn btn-secondary" href="{{ route('pasiens.index') }}">
                    <svg width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> Input gagal.<br><br>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- User Selection Options -->
                    <div class="form-card">
                        <h5 class="text-center mb-4">Pilih Opsi User Account</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="user-option-card" data-option="existing">
                                    <h5>Gunakan User yang Sudah Ada</h5>
                                    <p class="text-black-50 mb-0">Pilih dari user yang sudah terdaftar di sistem</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="user-option-card" data-option="new">
                                    <h5>Buat User Baru</h5>
                                    <p class="text-black-50 mb-0">Buat account user baru untuk pasien ini</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-card">
                        <h2>Data Pasien</h2>
                        <form action="{{ route('pasiens.store') }}" method="POST">
                            @csrf
                            
                            <!-- Hidden field untuk user option -->
                            <input type="hidden" name="user_option" id="userOption" value="{{ old('user_option', 'existing') }}">
                            
                            <!-- User Selection (Dynamic) -->
                            <div id="userSelectionSection">
                                <!-- Existing User Option -->
                                <div id="existingUserSection" class="mb-4" style="display: none;">
                                    <div class="form-group">
                                        <strong>Pilih User yang Sudah Ada:</strong>
                                        <select class="form-select" name="user_id" id="userSelect">
                                            <option value=""> - Pilih User - </option>
                                            @foreach($availableUsers as $user)
                                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} ({{ $user->email }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="userInfo" class="mt-2" style="display: none;">
                                            <span class="user-info" id="userDetail"></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- New User Option -->
                                <div id="newUserSection" class="mb-4" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <strong>Username:</strong>
                                                <input type="text" name="username" class="form-control" placeholder="Username untuk login" value="{{ old('username') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <strong>Email:</strong>
                                                <input type="email" name="email" class="form-control" placeholder="Email user" value="{{ old('email') }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <strong>Password:</strong>
                                                <input type="password" name="password" class="form-control" placeholder="Password (minimal 8 karakter)">
                                                <small class="text-muted">Password akan otomatis di-hash untuk keamanan</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Patient Data -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Nomor Pasien:</strong>
                                        <input type="text" name="nomorPasien" class="form-control" placeholder="Nomor Pasien" value="{{ old('nomorPasien', $nextNomorPasien) }}" readonly>
                                        <span class="auto-generated">Auto Generated</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Nama Pasien:</strong>
                                        <input type="text" name="namaPasien" class="form-control" placeholder="Nama Lengkap Pasien" value="{{ old('namaPasien') }}">
                                        <small class="text-muted">Nama ini akan disinkronkan dengan nama user</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Tanggal Lahir:</strong>
                                        <input type="date" class="form-control" name="tanggalLahir" value="{{ old('tanggalLahir') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Jenis Kelamin:</strong>
                                        <select class="form-select" name="jenisKelamin">
                                            <option value=""> - Pilih Jenis Kelamin - </option>
                                            <option value="Laki-laki" {{ old('jenisKelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="Perempuan" {{ old('jenisKelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <strong>Alamat Pasien:</strong>
                                        <textarea name="alamatPasien" class="form-control" rows="3" placeholder="Alamat Lengkap">{{ old('alamatPasien') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Kota Pasien:</strong>
                                        <input type="text" name="kotaPasien" class="form-control" placeholder="Kota Asal" value="{{ old('kotaPasien') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Usia Pasien:</strong>
                                        <input type="number" name="usiaPasien" class="form-control" placeholder="Usia (akan dihitung otomatis)" value="{{ old('usiaPasien') }}" readonly>
                                        <small class="text-muted">Akan dihitung otomatis berdasarkan tanggal lahir</small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary px-5">
                                    <svg width="16" height="16" fill="currentColor" class="bi bi-check-lg me-2" viewBox="0 0 16 16">
                                        <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/>
                                    </svg>
                                    Simpan Data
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
        const userOptionCards = document.querySelectorAll('.user-option-card');
        const userOptionInput = document.getElementById('userOption');
        const existingUserSection = document.getElementById('existingUserSection');
        const newUserSection = document.getElementById('newUserSection');
        const userSelect = document.getElementById('userSelect');
        const userInfo = document.getElementById('userInfo');
        const userDetail = document.getElementById('userDetail');
        const tanggalLahirInput = document.querySelector('input[name="tanggalLahir"]');
        const usiaPasienInput = document.querySelector('input[name="usiaPasien"]');
        
        // Initialize based on old values or default
        const currentOption = userOptionInput.value || 'existing';
        updateUserOptionDisplay(currentOption);
        
        // User option selection
        userOptionCards.forEach(function(card) {
            card.addEventListener('click', function() {
                const option = this.getAttribute('data-option');
                
                // Remove selected class from all cards
                userOptionCards.forEach(function(c) {
                    c.classList.remove('selected');
                });
                
                // Add selected class to clicked card
                this.classList.add('selected');
                
                // Update hidden input
                userOptionInput.value = option;
                
                // Show/hide appropriate sections
                updateUserOptionDisplay(option);
            });
        });
        
        function updateUserOptionDisplay(option) {
            // Update visual selection
            userOptionCards.forEach(function(card) {
                card.classList.remove('selected');
                if (card.getAttribute('data-option') === option) {
                    card.classList.add('selected');
                }
            });
            
            if (option === 'existing') {
                existingUserSection.style.display = 'block';
                newUserSection.style.display = 'none';
                
                // Clear new user fields
                const newUserInputs = newUserSection.querySelectorAll('input');
                newUserInputs.forEach(function(input) {
                    if (input.name !== 'namaPasien') { // Don't clear patient name
                        input.value = '';
                    }
                });
            } else {
                existingUserSection.style.display = 'none';
                newUserSection.style.display = 'block';
                
                // Clear existing user selection
                userSelect.value = '';
                userInfo.style.display = 'none';
            }
        }
        
        // User selection change handler
        userSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const userName = selectedOption.textContent.split(' (')[0];
                const userEmail = selectedOption.textContent.match(/\(([^)]+)\)/)[1];
                
                userDetail.innerHTML = 'User: ' + userName + ' | Email: ' + userEmail;
                userInfo.style.display = 'block';
            } else {
                userInfo.style.display = 'none';
            }
        });
        
        // Auto-calculate age from birth date
        tanggalLahirInput.addEventListener('change', function() {
            if (this.value) {
                const birthDate = new Date(this.value);
                const today = new Date();
                let age = today.getFullYear() - birthDate.getFullYear();
                const monthDiff = today.getMonth() - birthDate.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                
                usiaPasienInput.value = age;
            } else {
                usiaPasienInput.value = '';
            }
        });
        
        // Trigger age calculation if birth date already has value
        if (tanggalLahirInput.value) {
            tanggalLahirInput.dispatchEvent(new Event('change'));
        }
        
        // Show existing user info if already selected
        if (userSelect.value) {
            userSelect.dispatchEvent(new Event('change'));
        }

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

        // Validate form before submit
        form.addEventListener('submit', function(e) {
            const userOption = userOptionInput.value;
            
            if (userOption === 'existing' && !userSelect.value) {
                e.preventDefault();
                alert('Silakan pilih user yang sudah ada atau pilih opsi buat user baru.');
                return false;
            }
            
            if (userOption === 'new') {
                const username = document.querySelector('input[name="username"]').value;
                const email = document.querySelector('input[name="email"]').value;
                const password = document.querySelector('input[name="password"]').value;
                
                if (!username || !email || !password) {
                    e.preventDefault();
                    alert('Username, email, dan password wajib diisi untuk user baru.');
                    return false;
                }
                
                if (password.length < 8) {
                    e.preventDefault();
                    alert('Password minimal 8 karakter.');
                    return false;
                }
            }
        });
    });
    </script>
</body>
</html>