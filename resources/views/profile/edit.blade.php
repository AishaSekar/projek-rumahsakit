<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Medical Dashboard</title>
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
        }
        .dashboard-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        .dashboard-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.15);
        }
        .page-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .page-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 2rem;
        }
        .form-container {
            padding: 40px;
        }
        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 16px;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background-color: white;
            transform: translateY(-2px);
        }
        .profile-photo-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #667eea;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        .profile-photo:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .btn-secondary-custom {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            text-decoration: none;
        }
        .btn-secondary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
            color: white;
        }
        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }
        .text-danger {
            color: #dc3545 !important;
            font-size: 0.875rem;
            margin-top: 5px;
        }
        .file-upload-container {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        .file-upload-btn {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-align: left;
        }
        .file-upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .form-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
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
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="dashboard-card">
                        <!-- Page Header -->
                        <div class="page-header">
                            <h2>
                                <svg width="32" height="32" fill="currentColor" class="me-3" viewBox="0 0 16 16">
                                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                </svg>
                                Edit Profile
                            </h2>
                            <p class="mb-0 mt-2" style="opacity: 0.9;">Perbarui informasi profil Anda</p>
                        </div>

                        <div class="form-container">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                    </svg>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Profile Photo Section -->
                                <div class="form-section">
                                    <h5 class="form-section-title">
                                        <svg width="20" height="20" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                            <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                            <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                                        </svg>
                                        Foto Profil
                                    </h5>
                                    <div class="profile-photo-container">
                                        @if($user->profile_photo)
                                            <img src="{{ asset('uploads/profile/'.$user->profile_photo) }}" 
                                                 class="profile-photo mb-3" 
                                                 alt="Profile Photo"
                                                 id="profilePreview">
                                        @else
                                            <img src="{{ asset('default-profile.png') }}" 
                                                 class="profile-photo mb-3" 
                                                 alt="Profile Photo"
                                                 id="profilePreview">
                                        @endif
                                    </div>
                                    <div class="file-upload-container">
                                        <input type="file" 
                                               name="profile_photo" 
                                               class="form-control" 
                                               accept="image/*"
                                               id="profilePhotoInput"
                                               onchange="previewImage(this)">
                                        @error('profile_photo')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted mt-2 d-block">
                                            <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 16 16">
                                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533L8.93 6.588zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                                            </svg>
                                            Format: JPG, JPEG, PNG. Maksimal 2MB
                                        </small>
                                    </div>
                                </div>

                                <!-- Personal Information Section -->
                                <div class="form-section">
                                    <h5 class="form-section-title">
                                        <svg width="20" height="20" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                        </svg>
                                        Informasi Personal
                                    </h5>
                                    <div class="mb-4">
                                        <label class="form-label">
                                            <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                                            </svg>
                                            Nama Lengkap
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               class="form-control" 
                                               value="{{ old('name', $user->name) }}" 
                                               required
                                               placeholder="Masukkan nama lengkap Anda">
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Data Pasien Section -->
                                <div class="form-section mt-4">
                                    <h5 class="form-section-title">
                                        <svg width="20" height="20" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                            <path d="M8 1a7 7 0 1 1 0 14A7 7 0 0 1 8 1zm0 1a6 6 0 1 0 0 12A6 6 0 0 0 8 2z"/>
                                        </svg>
                                        Data Pasien
                                    </h5>
                                    <form action="{{ route('profile.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="pasien_form" value="1">
                                        @if($pasien)
                                            <div class="mb-3">
                                                <label class="form-label">Nomor Pasien</label>
                                                <input type="text" class="form-control" value="{{ $pasien->nomorPasien }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Pasien</label>
                                                <input type="text" name="namaPasien" class="form-control" value="{{ $user->name }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Lahir</label>
                                                <input type="date" name="tanggalLahir" class="form-control" value="{{ old('tanggalLahir', $pasien->tanggalLahir) }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Jenis Kelamin</label>
                                                <select name="jenisKelamin" class="form-control" required>
                                                    <option value="Laki-laki" {{ $pasien->jenisKelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                    <option value="Perempuan" {{ $pasien->jenisKelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alamat</label>
                                                <input type="text" name="alamatPasien" class="form-control" value="{{ old('alamatPasien', $pasien->alamatPasien) }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kota</label>
                                                <input type="text" name="kotaPasien" class="form-control" value="{{ old('kotaPasien', $pasien->kotaPasien) }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Usia</label>
                                                <input type="number" id="usiaPasien" class="form-control" value="{{ $pasien ? $pasien->usiaPasien : '' }}" readonly>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-primary-custom">Update Data Pasien</button>
                                            </div>
                                        @else
                                            <div class="alert alert-warning mb-3">
                                                Data pasien belum ada. Silakan isi data di bawah ini.
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Pasien</label>
                                                <input type="text" name="namaPasien" class="form-control" value="{{ $user->name }}" readonly>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tanggal Lahir</label>
                                                <input type="date" name="tanggalLahir" class="form-control" value="{{ old('tanggalLahir') }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Jenis Kelamin</label>
                                                <select name="jenisKelamin" class="form-control" required>
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="Laki-laki" {{ old('jenisKelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                    <option value="Perempuan" {{ old('jenisKelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Alamat</label>
                                                <input type="text" name="alamatPasien" class="form-control" value="{{ old('alamatPasien') }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kota</label>
                                                <input type="text" name="kotaPasien" class="form-control" value="{{ old('kotaPasien') }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Usia</label>
                                                <input type="number" id="usiaPasien" class="form-control" value="" readonly>
                                            </div>
                                            <div class="text-end">
                                                <button type="submit" class="btn btn-success-custom">Simpan Data Pasien</button>
                                            </div>
                                        @endif
                                    </form>
                                </div>

                                <!-- Action Buttons -->
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary-custom me-3">
                                        <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                            <path d="M15.854.146a.5.5 0 0 1 .11.54L13.026 8.2v.001a.5.5 0 0 1-.11.54L.896 14.854a.5.5 0 0 1-.54.11.5.5 0 0 1-.11-.54L2.974 7.8v-.001a.5.5 0 0 1 .11-.54L14.854.146a.5.5 0 0 1 .54-.11.5.5 0 0 1 .11.54zM11.636 2.05L2.05 11.636 10.05 6.95l1.586-4.9zm-9.586 7.9L10.95 1.05 6.05 9.95l-4.9 1.586z"/>
                                        </svg>
                                        Simpan Perubahan
                                    </button>
                                    <a href="{{ route('home') }}" class="btn btn-secondary-custom">
                                        <svg width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                                        </svg>
                                        Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview function
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePreview').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function hitungUsia(tglLahir) {
        if (!tglLahir) return '';
        const today = new Date();
        const birthDate = new Date(tglLahir);
        let usia = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            usia--;
        }
        return usia;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tglLahirInput = document.querySelector('input[name="tanggalLahir"]');
        const usiaInput = document.getElementById('usiaPasien');
        if (tglLahirInput && usiaInput) {
            tglLahirInput.addEventListener('change', function() {
                usiaInput.value = hitungUsia(this.value);
            });
            // Set usia saat halaman dibuka jika sudah ada tanggal lahir
            if (tglLahirInput.value) {
                usiaInput.value = hitungUsia(tglLahirInput.value);
            }
        }
    });

        // Add smooth scrolling and interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects to navigation items
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.transition = 'all 0.3s ease';
                });
                link.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Add fade-in animation for form sections
            const formSections = document.querySelectorAll('.form-section');
            formSections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                section.style.transition = 'all 0.5s ease';
                
                setTimeout(() => {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 200);
            });

            // Add floating label effect
            const formInputs = document.querySelectorAll('.form-control');
            formInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentNode.classList.add('focused');
                });
                input.addEventListener('blur', function() {
                    if (this.value === '') {
                        this.parentNode.classList.remove('focused');
                    }
                });
            });

            // Form validation enhancement
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = document.querySelector('.btn-primary-custom');
                    submitBtn.innerHTML = `
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Menyimpan...
                    `;
                    submitBtn.disabled = true;
                });
            }
        });
    </script>
</body>
</html>