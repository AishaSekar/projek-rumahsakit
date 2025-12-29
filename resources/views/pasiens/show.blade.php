<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien - Medical Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .detail-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .patient-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .patient-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255, 255, 255, 0.05) 10px,
                rgba(255, 255, 255, 0.05) 20px
            );
            animation: float 20s linear infinite;
        }
        @keyframes float {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        .patient-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 2rem;
            position: relative;
            z-index: 2;
        }
        .patient-id {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 10px;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }
        .detail-content {
            padding: 30px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .info-item {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .info-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(102, 126, 234, 0.05), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        .info-item:hover::before {
            transform: translateX(100%);
        }
        .info-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
        }
        .info-label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-value {
            color: #495057;
            font-size: 1.1rem;
            font-weight: 500;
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
        .user-badge {
            background: linear-gradient(135deg, #17a2b8 0%, #007bff 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 5px;
        }
        .time-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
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
                <h2>
                    <i class="fas fa-user-injured me-2"></i>
                    Detail Pasien: {{ $pasien->namaPasien }}
                </h2>
                <div>
                    <a class="btn btn-warning me-2" href="{{ route('pasiens.edit', $pasien->id) }}">
                        <i class="fas fa-edit me-1"></i>
                        Edit
                    </a>
                    <a class="btn btn-secondary" href="{{ route('pasiens.index') }}">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="detail-card">
                        <!-- Patient Header -->
                        <div class="patient-header">
                            <h2>{{ $pasien->namaPasien }}</h2>
                            <div class="patient-id">No. Pasien: {{ $pasien->nomorPasien }}</div>
                        </div>

                        <!-- Detail Content -->
                        <div class="detail-content">
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-id-card"></i>
                                        Nomor Pasien
                                    </div>
                                    <div class="info-value">{{ $pasien->nomorPasien }}</div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-user"></i>
                                        Nama Pasien
                                    </div>
                                    <div class="info-value">{{ $pasien->namaPasien }}</div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-birthday-cake"></i>
                                        Tanggal Lahir
                                    </div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($pasien->tanggalLahir)->format('d M Y') }}
                                        <small class="text-muted d-block">{{ $pasien->usiaPasien }} tahun</small>
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        @if($pasien->jenisKelamin == 'Laki-laki')
                                            <i class="fas fa-male text-primary"></i>
                                        @else
                                            <i class="fas fa-female text-danger"></i>
                                        @endif
                                        Jenis Kelamin
                                    </div>
                                    <div class="info-value">{{ $pasien->jenisKelamin }}</div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Alamat
                                    </div>
                                    <div class="info-value">
                                        {{ $pasien->alamatPasien }}, {{ $pasien->kotaPasien }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        Usia
                                    </div>
                                    <div class="info-value">
                                        <span class="badge bg-primary fs-6">{{ $pasien->usiaPasien }} tahun</span>
                                    </div>
                                </div>

                                @if($pasien->user)
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-user-circle"></i>
                                        User Account
                                    </div>
                                    <div class="info-value">
                                        {{ $pasien->user->name }}
                                        <div class="user-badge">{{ $pasien->user->username }}</div>
                                        <small class="text-muted d-block">{{ $pasien->user->email }}</small>
                                        <small class="text-muted d-block">Role: {{ ucfirst($pasien->user->role) }}</small>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Time Information Card -->
                    <div class="time-card">
                        <div class="card-header bg-transparent border-0">
                            <h6 class="mb-0 text-muted">
                                <i class="fas fa-clock"></i> Informasi Waktu
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Dibuat:</strong> {{ $pasien->created_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <strong>Terakhir Diupdate:</strong> {{ $pasien->updated_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add interactive effects
        document.addEventListener('DOMContentLoaded', function() {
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

            // Animate info items on scroll
            const infoItems = document.querySelectorAll('.info-item');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }, index * 100);
                    }
                });
            }, { threshold: 0.1 });

            // Set initial state and observe
            infoItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(30px)';
                item.style.transition = 'all 0.6s ease';
                observer.observe(item);
            });

            // Add CSS for animations
            const style = document.createElement('style');
            style.textContent = `
                .info-item {
                    transition: all 0.6s ease;
                }
                
                .patient-header {
                    animation: fadeInDown 1s ease-out;
                }
                
                @keyframes fadeInDown {
                    0% {
                        opacity: 0;
                        transform: translateY(-30px);
                    }
                    100% {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);

            // Add counting animation for age
            const ageElement = document.querySelector('.info-value .badge');
            if (ageElement && ageElement.textContent.includes('tahun')) {
                const ageText = ageElement.textContent;
                const finalAge = parseInt(ageText);
                if (!isNaN(finalAge)) {
                    let currentAge = 0;
                    const increment = Math.ceil(finalAge / 20);
                    
                    const countUp = () => {
                        if (currentAge < finalAge) {
                            currentAge += increment;
                            if (currentAge > finalAge) currentAge = finalAge;
                            ageElement.textContent = currentAge + ' tahun';
                            setTimeout(countUp, 50);
                        }
                    };
                    
                    // Start counting after a delay
                    setTimeout(countUp, 1000);
                }
            }
        });
    </script>
</body>
</html>