<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Kunjungan Baru - Medical Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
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
        .info-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 25px;
            margin-bottom: 25px;
        }
        .info-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
            margin: -25px -25px 20px -25px;
            font-weight: 600;
        }
        .info-card-header.success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        .info-card-header.info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        }
        .info-card-header.warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
        }
        .patient-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .patient-info-item {
            padding: 15px;
            background: rgba(102, 126, 234, 0.05);
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .patient-info-item strong {
            color: #2c3e50;
            display: block;
            margin-bottom: 5px;
        }
        .form-hint {
            color: #6c757d;
            font-size: 0.875rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .warning-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .warning-box h6 {
            color: #856404;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .warning-box ul {
            color: #856404;
            margin: 0;
        }
        .warning-box li {
            margin-bottom: 8px;
        }
        .btn-lg {
            padding: 15px 35px;
            font-size: 1.1rem;
            border-radius: 25px;
        }
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            .patient-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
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
                    <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                    @if(Auth::user()->role == 'user')
                        <!-- Menu untuk User -->
                        <li class="nav-item"><a class="nav-link active" href="{{ route('kunjungan.user.index') }}">Buat Kunjungan</a></li>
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
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <div>
                    <h2>
                        <i class="fas fa-calendar-plus me-2"></i>
                        Buat Kunjungan Baru
                    </h2>
                    <small class="text-white-50">Ajukan permintaan kunjungan dan konsultasi dengan dokter</small>
                </div>
                <a class="btn btn-secondary" href="{{ route('kunjungan.user.index') }}">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="fas fa-exclamation-triangle me-1"></i> Whoops!</strong> Input gagal.<br><br>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <!-- Patient Information Card -->
                    <div class="info-card">
                        <div class="info-card-header">
                            <h6 class="mb-0"><i class="fas fa-user-injured me-2"></i> Data Pasien</h6>
                        </div>
                        <div class="patient-info">
                            <div class="patient-info-item">
                                <strong>Nama Pasien</strong>
                                <span>{{ $pasien->namaPasien }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Nomor Pasien</strong>
                                <span>{{ $pasien->nomorPasien }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Tanggal Lahir</strong>
                                <span>{{ $pasien->tanggalLahir }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Jenis Kelamin</strong>
                                <span>{{ $pasien->jenisKelamin }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Alamat</strong>
                                <span>{{ $pasien->alamatPasien }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Kota</strong>
                                <span>{{ $pasien->kotaPasien }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Card -->
                    <div class="form-card">
                        <h2><i class="fas fa-plus-circle me-2"></i> Form Kunjungan Baru</h2>
                        
                        <form action="{{ route('kunjungan.user.store') }}" method="POST">
                            @csrf

                            <!-- Visit Details Section -->
                            <div class="info-card">
                                <div class="info-card-header success">
                                    <h6 class="mb-0"><i class="fas fa-notes-medical me-2"></i> Detail Kunjungan</h6>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label"><strong>Keluhan / Gejala yang Dialami:</strong></label>
                                    <textarea class="form-control" name="keluhan" rows="4" placeholder="Deskripsikan keluhan, gejala, atau kondisi yang dialami secara detail..." required>{{ old('keluhan') }}</textarea>
                                    <div class="form-hint">
                                        <i class="fas fa-info-circle"></i>
                                        <span>Minimal 10 karakter, maksimal 1000 karakter</span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><strong>Jenis Perawatan:</strong></label>
                                            <select class="form-select" name="jenis_perawatan" required>
                                                <option value="">- Pilih Jenis Perawatan -</option>
                                                <option value="rawat_jalan" {{ old('jenis_perawatan') == 'rawat_jalan' ? 'selected' : '' }}>Rawat Jalan</option>
                                                <option value="rawat_inap" {{ old('jenis_perawatan') == 'rawat_inap' ? 'selected' : '' }}>Rawat Inap</option>
                                            </select>
                                            <div class="form-hint">
                                                <i class="fas fa-bed"></i>
                                                <span>Rawat Jalan: konsultasi biasa. Rawat Inap: memerlukan perawatan di rumah sakit</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><strong>Tanggal Kunjungan yang Diinginkan:</strong></label>
                                            <input type="date" class="form-control" name="tanggal_kunjungan" 
                                                   value="{{ old('tanggal_kunjungan') }}" 
                                                   min="{{ date('Y-m-d') }}" required>
                                            <div class="form-hint">
                                                <i class="fas fa-calendar"></i>
                                                <span>Pilih tanggal minimal hari ini</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Important Information -->
                            <div class="info-card">
                                <div class="info-card-header info">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informasi Penting</h6>
                                </div>
                                
                                <div class="warning-box">
                                    <h6><i class="fas fa-exclamation-triangle me-1"></i> Perhatian:</h6>
                                    <ul class="mb-0">
                                        <li>Kunjungan akan dalam status <strong>pending</strong> hingga dikonfirmasi operator</li>
                                        <li>Operator akan menentukan dokter yang sesuai berdasarkan keluhan yang Anda jelaskan</li>
                                        <li>Anda dapat membatalkan kunjungan selama masih dalam status <strong>pending</strong> atau <strong>diproses</strong></li>
                                        <li>Untuk kasus darurat, silakan langsung ke IGD</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg me-3">
                                    <i class="fas fa-paper-plane me-2"></i> Ajukan Kunjungan
                                </button>
                                <a href="{{ route('kunjungan.user.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times me-2"></i> Batal
                                </a>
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
            // Auto-select date to tomorrow as default
            const dateInput = document.querySelector('input[name="tanggal_kunjungan"]');
            if (!dateInput.value) {
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                dateInput.value = tomorrow.toISOString().split('T')[0];
            }

            // Add interactive effects to navigation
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
            const requiredInputs = form.querySelectorAll('input[required], select[required], textarea[required]');
            
            requiredInputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.style.borderColor = '#dc3545';
                        this.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
                    } else {
                        this.style.borderColor = '#28a745';
                        this.style.boxShadow = '0 0 0 0.2rem rgba(40, 167, 69, 0.25)';
                    }
                });

                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.style.borderColor = '#28a745';
                        this.style.boxShadow = '0 0 0 0.2rem rgba(40, 167, 69, 0.25)';
                    }
                });
            });

            // Character counter for textarea
            const keluhanTextarea = document.querySelector('textarea[name="keluhan"]');
            if (keluhanTextarea) {
                const hint = keluhanTextarea.parentNode.querySelector('.form-hint span');
                const originalText = hint.textContent;
                
                keluhanTextarea.addEventListener('input', function() {
                    const length = this.value.length;
                    const maxLength = 1000;
                    const minLength = 10;
                    
                    if (length < minLength) {
                        hint.textContent = ${originalText} (${length}/${maxLength} karakter - minimal ${minLength});
                        hint.style.color = '#dc3545';
                    } else if (length > maxLength) {
                        hint.textContent = ${originalText} (${length}/${maxLength} karakter - melebihi maksimal!);
                        hint.style.color = '#dc3545';
                    } else {
                        hint.textContent = ${originalText} (${length}/${maxLength} karakter);
                        hint.style.color = '#28a745';
                    }
                });
            }

            // Auto-dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });

            // Add smooth hover effects to patient info items
            const patientInfoItems = document.querySelectorAll('.patient-info-item');
            patientInfoItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 15px rgba(102, 126, 234, 0.15)';
                    this.style.transition = 'all 0.3s ease';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });
        });
    </script>
</body>
</html>