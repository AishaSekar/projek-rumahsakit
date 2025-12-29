<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokter - Medical Dashboard</title>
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
        .doctor-info {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .doctor-info h5 {
            margin: 0;
            font-weight: 600;
        }
        .ruangan-info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 8px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-left: 10px;
            display: inline-block;
        }
        .current-ruangan {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            color: #8b4513;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #ff7f50;
        }
        .current-ruangan strong {
            color: #d2691e;
        }
        .user-option-card {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .user-option-card.active {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.05);
        }
        .user-fields {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            border: 1px solid #667eea;
        }
        .user-fields.show {
            display: block;
        }
        .current-user-info {
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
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
                <h2>Edit Data Dokter</h2>
                <a class="btn btn-secondary" href="{{ route('dktr.index') }}">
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

                    <!-- Doctor Info Header -->
                    <div class="doctor-info">
                        <h5>Edit: {{ $dktr->namaDokter }} ({{ $dktr->idDokter }})</h5>
                    </div>

                    <!-- Current User Info -->
                    <div class="current-user-info">
                        <strong>User Account Saat Ini:</strong> {{ $dktr->user->name ?? 'N/A' }} ({{ $dktr->user->email ?? 'N/A' }})
                    </div>

                    <div class="form-card">
                        <h2>Form Edit Dokter</h2>

                        <form action="{{ route('dktr.update', $dktr->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- User Option Selection -->
                            <div class="form-group">
                                <strong>Pilih Opsi User Account:</strong>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="user-option-card {{ old('user_option', 'existing') == 'existing' ? 'active' : '' }}" onclick="selectUserOption('existing')">
                                            <input type="radio" name="user_option" value="existing" id="existing_user" {{ old('user_option', 'existing') == 'existing' ? 'checked' : '' }}>
                                            <label for="existing_user" class="form-check-label ms-2">
                                                <strong>Gunakan User Yang Sudah Ada</strong><br>
                                                <small class="text-muted">Pilih dari user yang sudah terdaftar dengan role dokter</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="user-option-card {{ old('user_option') == 'new' ? 'active' : '' }}" onclick="selectUserOption('new')">
                                            <input type="radio" name="user_option" value="new" id="new_user" {{ old('user_option') == 'new' ? 'checked' : '' }}>
                                            <label for="new_user" class="form-check-label ms-2">
                                                <strong>Buat User Baru</strong><br>
                                                <small class="text-muted">Buat account user baru untuk dokter ini</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Existing User Fields -->
                            <div id="existingUserFields" class="user-fields {{ old('user_option', 'existing') == 'existing' ? 'show' : '' }}">
                                <div class="form-group">
                                    <strong>Pilih User:</strong>
                                    <select class="form-select" name="user_id" id="user_id">
                                        <option value="">- Pilih User -</option>
                                        @foreach($availableUsers as $user)
                                            <option value="{{ $user->id }}" 
                                                    data-name="{{ $user->name }}" 
                                                    data-email="{{ $user->email }}"
                                                    {{ old('user_id', $dktr->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- New User Fields -->
                            <div id="newUserFields" class="user-fields {{ old('user_option') == 'new' ? 'show' : '' }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Username:</strong>
                                            <input type="text" name="username" class="form-control" placeholder="Masukkan Username" value="{{ old('username') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Email:</strong>
                                            <input type="email" name="email" class="form-control" placeholder="Masukkan Email" value="{{ old('email') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <strong>Password:</strong>
                                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doctor Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>ID Dokter:</strong>
                                        <input type="text" name="idDokter" class="form-control" value="{{ old('idDokter', $dktr->idDokter) }}" placeholder="ID DOKTER">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Nama Dokter:</strong>
                                        <input type="text" name="namaDokter" class="form-control" value="{{ old('namaDokter', $dktr->namaDokter) }}" placeholder="NAMA DOKTER">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Tanggal Lahir:</strong>
                                        <input type="date" class="form-control" name="tanggalLahir" value="{{ old('tanggalLahir', $dktr->tanggalLahir->format('Y-m-d')) }}">
                                        <small class="text-muted">Format: YYYY-MM-DD</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Jam Praktik:</strong>
                                        <input type="time" name="jamPraktik" class="form-control" value="{{ old('jamPraktik', $dktr->jamPraktik) }}" placeholder="Contoh: 08:00-12:00">
                                        <small class="text-muted">Format: HH:MM-HH:MM atau keterangan jadwal praktik</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Spesialisasi:</strong>
                                        <select class="form-select" name="spesialisasi">
                                            <option value="">- Pilih Spesialisasi -</option>
                                            <option value="Poli Umum" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Umum' ? 'selected' : '' }}>Poli Umum</option>
                                            <option value="Poli Anak" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Anak' ? 'selected' : '' }}>Poli Anak</option>
                                            <option value="Poli Gigi" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Gigi' ? 'selected' : '' }}>Poli Gigi</option>
                                            <option value="Poli Mata" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Mata' ? 'selected' : '' }}>Poli Mata</option>
                                            <option value="Poli Kulit" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Kulit' ? 'selected' : '' }}>Poli Kulit</option>
                                            <option value="Poli Penyakit Dalam" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Penyakit Dalam' ? 'selected' : '' }}>Poli Penyakit Dalam</option>
                                            <option value="Poli Konseling" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Konseling' ? 'selected' : '' }}>Poli Konseling</option>
                                            <option value="Poli Saraf" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Saraf' ? 'selected' : '' }}>Poli Saraf</option>
                                            <option value="Poli THT" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli THT' ? 'selected' : '' }}>Poli THT</option>
                                            <option value="Poli Bedah" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Bedah' ? 'selected' : '' }}>Poli Bedah</option>
                                            <option value="Poli Paru" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Paru' ? 'selected' : '' }}>Poli Paru</option>
                                            <option value="Poli Jantung" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Jantung' ? 'selected' : '' }}>Poli Jantung</option>
                                            <option value="Poli Gizi Klinik" {{ old('spesialisasi', $dktr->spesialisasi) == 'Poli Gizi Klinik' ? 'selected' : '' }}>Poli Gizi Klinik</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <strong>Ruangan Praktik:</strong>
                                        <select class="form-select" name="lokasiPraktik" id="ruanganSelect">
                                            <option value="">- Pilih Ruangan -</option>
                                            @foreach($ruangans as $ruangan)
                                                <option value="{{ $ruangan->namaRuangan }}" 
                                                        data-kode="{{ $ruangan->kodeRuangan }}" 
                                                        data-lokasi="{{ $ruangan->lokasi }}" 
                                                        data-kapasitas="{{ $ruangan->dayaTampung }}"
                                                        {{ old('lokasiPraktik', $dktr->lokasiPraktik) == $ruangan->namaRuangan ? 'selected' : '' }}>
                                                    {{ $ruangan->namaRuangan }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="ruanganInfo" class="mt-2" style="display: none;">
                                            <span class="ruangan-info" id="ruanganDetail"></span>
                                        </div>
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
            // Handle user option selection
            function selectUserOption(option) {
                // Remove active class from all cards
                document.querySelectorAll('.user-option-card').forEach(card => {
                    card.classList.remove('active');
                });

                // Hide all user fields
                document.querySelectorAll('.user-fields').forEach(field => {
                    field.classList.remove('show');
                });

                // Activate selected option
                const selectedCard = document.querySelector(`input[value="${option}"]`).closest('.user-option-card');
                selectedCard.classList.add('active');
                
                // Check the radio button
                document.querySelector(`input[value="${option}"]`).checked = true;

                // Show corresponding fields
                if (option === 'existing') {
                    document.getElementById('existingUserFields').classList.add('show');
                } else if (option === 'new') {
                    document.getElementById('newUserFields').classList.add('show');
                }
            }

            // Make selectUserOption available globally
            window.selectUserOption = selectUserOption;

            // Initialize based on current selection
            const currentOption = document.querySelector('input[name="user_option"]:checked');
            if (currentOption) {
                selectUserOption(currentOption.value);
            }

            // Handle existing user selection
            const userSelect = document.getElementById('user_id');
            const namaDokterInput = document.querySelector('input[name="namaDokter"]');

            userSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const userName = selectedOption.getAttribute('data-name');
                    if (userName && document.querySelector('input[name="user_option"]:checked').value === 'existing') {
                        namaDokterInput.value = userName;
                    }
                }
            });

            // Handle ruangan selection
            const ruanganSelect = document.getElementById('ruanganSelect');
            const ruanganInfo = document.getElementById('ruanganInfo');
            const ruanganDetail = document.getElementById('ruanganDetail');

            ruanganSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                
                if (selectedOption.value) {
                    const kode = selectedOption.getAttribute('data-kode');
                    const lokasi = selectedOption.getAttribute('data-lokasi');
                    const kapasitas = selectedOption.getAttribute('data-kapasitas');
                    
                    if (kode && lokasi && kapasitas) {
                        ruanganDetail.innerHTML = `Kode: ${kode} | Lokasi: ${lokasi} | Kapasitas: ${kapasitas}`;
                        ruanganInfo.style.display = 'block';
                    } else {
                        ruanganInfo.style.display = 'none';
                    }
                } else {
                    ruanganInfo.style.display = 'none';
                }
            });

            // Trigger change event on page load to show ruangan info if needed
            if (ruanganSelect.value) {
                ruanganSelect.dispatchEvent(new Event('change'));
            }

            // Add interactive effects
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

            // Form validation feedback
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select');
            
            inputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value.trim() === '') {
                        this.style.borderColor = '#dc3545';
                    } else {
                        this.style.borderColor = '#28a745';
                    }
                });
            });

            // Animate doctor info header
            const doctorInfo = document.querySelector('.doctor-info');
            doctorInfo.style.animation = 'fadeInDown 0.8s ease-out';

            // Add CSS animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fadeInDown {
                    0% {
                        opacity: 0;
                        transform: translateY(-20px);
                    }
                    100% {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>