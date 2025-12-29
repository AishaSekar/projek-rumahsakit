<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kunjungan - Medical Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .visit-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .visit-header::before {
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
        .visit-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 2rem;
            position: relative;
            z-index: 2;
        }
        .visit-id {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 10px;
            font-weight: 500;
            position: relative;
            z-index: 2;
        }
        .status-badge {
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-weight: 500;
            display: inline-block;
            margin: 10px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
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
        .btn-primary {
            background: linear-gradient(90deg, #0d6efd, #0b5ed7);
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #0b5ed7, #0a58ca);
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
            flex-wrap: wrap;
            gap: 15px;
        }
        .page-header h2 {
            color: white;
            margin: 0;
            font-weight: 600;
        }
        .page-header .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .location-badge {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-block;
            margin-top: 5px;
        }
        .user-account-info {
            background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .user-account-info h6 {
            margin: 0 0 8px 0;
            font-weight: 600;
        }
        .user-detail {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .medical-record {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid #20c997;
        }
        .action-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .no-medical-record {
            text-align: center;
            padding: 40px 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-top: 20px;
        }
        .medical-record-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
        }
        .medical-record-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
            color: #495057;
        }
        .medical-record-body {
            padding: 20px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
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
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <div>
                    <h2><i class="fas fa-calendar-alt"></i> Detail Kunjungan Pasien</h2>
                    <small class="text-white-50">Informasi lengkap kunjungan dan pemeriksaan</small>
                </div>
                <div class="btn-group">
                    <a class="btn btn-secondary" href="{{ route('kunjungan.dokter.index') }}">
                        <svg width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                        </svg>
                        Kembali
                    </a>
                    @if(in_array($kunjungan->status, ['diterima', 'diproses']))
                        <a class="btn btn-primary" href="{{ route('kunjungan.dokter.edit', $kunjungan->id) }}">
                            <i class="fas fa-stethoscope"></i> Periksa Pasien
                        </a>
                    @endif
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="detail-card">
                        <!-- Visit Header -->
                        <div class="visit-header">
                            <h2>Kunjungan Medis</h2>
                            <div class="visit-id">ID: {{ $kunjungan->nomorRekamMedis }}</div>
                            <div class="status-badge 
                                @switch($kunjungan->status)
                                    @case('pending') bg-warning @break
                                    @case('diproses') bg-info @break
                                    @case('diterima') bg-success @break
                                    @case('selesai') bg-primary @break
                                    @case('ditolak') bg-danger @break
                                    @case('dibatalkan') bg-secondary @break
                                @endswitch
                            ">
                                <i class="fas 
                                    @switch($kunjungan->status)
                                        @case('pending') fa-clock @break
                                        @case('diproses') fa-cogs @break
                                        @case('diterima') fa-check-circle @break
                                        @case('selesai') fa-check-double @break
                                        @case('ditolak') fa-times-circle @break
                                        @case('dibatalkan') fa-ban @break
                                    @endswitch
                                me-2"></i>
                                Status: {{ ucfirst($kunjungan->status) }}
                            </div>
                        </div>

                        <!-- Detail Content -->
                        <div class="detail-content">
                            <div class="info-grid">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-calendar"></i>
                                        Tanggal Kunjungan
                                    </div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d F Y') }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-user-md"></i>
                                        Jenis Perawatan
                                    </div>
                                    <div class="info-value">
                                        {{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-stethoscope"></i>
                                        Dokter Penanggung Jawab
                                    </div>
                                    <div class="info-value">
                                        {{ $kunjungan->dokter->user->name ?? 'Belum ditentukan' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-user-cog"></i>
                                        Operator
                                    </div>
                                    <div class="info-value">
                                        {{ $kunjungan->operator->name ?? 'Belum ditentukan' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-clock"></i>
                                        Tanggal Request
                                    </div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($kunjungan->tanggal_request)->format('d F Y H:i') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Patient Information -->
                            <div class="info-item mt-4">
                                <div class="info-label">
                                    <i class="fas fa-user-injured"></i>
                                    Informasi Pasien
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong>Nama:</strong> {{ $kunjungan->pasien->namaPasien }}
                                        </p>
                                        <p class="mb-2">
                                            <strong>Nomor Rekam Medis:</strong> {{ $kunjungan->nomorRekamMedis }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Usia:</strong> {{ \Carbon\Carbon::parse($kunjungan->pasien->tanggalLahir)->age }} tahun
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2">
                                            <strong>Jenis Kelamin:</strong> {{ $kunjungan->pasien->jenisKelamin }}
                                        </p>
                                        <p class="mb-2">
                                            <strong>Alamat:</strong> {{ $kunjungan->pasien->alamatPasien }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Kota:</strong> {{ $kunjungan->pasien->kotaPasien ?? 'Tidak tersedia' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Keluhan -->
                            <div class="info-item mt-4">
                                <div class="info-label">
                                    <i class="fas fa-comment-medical"></i>
                                    Keluhan
                                </div>
                                <div class="info-value mt-2">
                                    {{ $kunjungan->keluhan }}
                                </div>
                            </div>

                            <!-- Medical Records -->
                            @if($kunjungan->riwayats && $kunjungan->riwayats->count() > 0)
                            <div class="medical-record">
                                <h5 class="mb-3"><i class="fas fa-notes-medical"></i> Riwayat Pemeriksaan</h5>
                                @foreach($kunjungan->riwayats as $riwayat)
                                <div class="medical-record-card">
                                    <div class="medical-record-header">
                                        <i class="fas fa-calendar-check me-2"></i>
                                        Pemeriksaan Tanggal: {{ \Carbon\Carbon::parse($riwayat->created_at)->format('d F Y H:i') }}
                                    </div>
                                    <div class="medical-record-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-disease me-1"></i>Penyakit Pasien:</strong><br>
                                                    {{ $riwayat->penyakitPasien }}
                                                </p>
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-diagnoses me-1"></i>Diagnosa Dokter:</strong><br>
                                                    {{ $riwayat->diagnosa_dokter }}
                                                </p>
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-hand-holding-medical me-1"></i>Perawatan:</strong><br>
                                                    {{ $riwayat->perawatan }}
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-pills me-1"></i>Obat:</strong><br>
                                                    {{ $riwayat->obat }}
                                                </p>
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-prescription-bottle me-1"></i>Dosis:</strong><br>
                                                    {{ $riwayat->dosis }}
                                                </p>
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-heartbeat me-1"></i>Status:</strong><br>
                                                    <span class="badge bg-{{ $riwayat->status == 'sembuh' ? 'success' : 'warning' }}">
                                                        {{ $riwayat->status == 'sembuh' ? 'Sembuh' : 'Masih Sakit' }}
                                                    </span>
                                                </p>
                                                @if($riwayat->ruangan)
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-bed me-1"></i>Ruangan:</strong><br>
                                                    {{ $riwayat->ruangan->namaRuangan }} ({{ $riwayat->ruangan->kodeRuangan }})
                                                </p>
                                                @endif
                                                @if($riwayat->tanggalMasuk)
                                                <p class="mb-2">
                                                    <strong><i class="fas fa-sign-in-alt me-1"></i>Tanggal Masuk:</strong><br>
                                                    {{ \Carbon\Carbon::parse($riwayat->tanggalMasuk)->format('d F Y') }}
                                                </p>
                                                @endif
                                                @if($riwayat->tanggalKeluar)
                                                <p class="mb-0">
                                                    <strong><i class="fas fa-sign-out-alt me-1"></i>Tanggal Keluar:</strong><br>
                                                    {{ \Carbon\Carbon::parse($riwayat->tanggalKeluar)->format('d F Y') }}
                                                </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <div class="no-medical-record">
                                <i class="fas fa-notes-medical fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum Ada Riwayat Pemeriksaan</h5>
                                <p class="text-muted">Pasien ini belum dilakukan pemeriksaan.</p>
                                @if(in_array($kunjungan->status, ['diterima', 'diproses']))
                                <a href="{{ route('kunjungan.dokter.edit', $kunjungan->id) }}" class="btn btn-primary">
                                    <i class="fas fa-stethoscope"></i> Lakukan Pemeriksaan
                                </a>
                                @endif
                            </div>
                            @endif

                            <!-- Action Buttons -->
                            @if(in_array($kunjungan->status, ['diterima', 'diproses']))
                            <div class="action-buttons text-center">
                                <a href="{{ route('kunjungan.dokter.edit', $kunjungan->id) }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-stethoscope"></i> Mulai Pemeriksaan
                                </a>
                            </div>
                            @endif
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
                @keyframes pulse {
                    0% { transform: scale(1); }
                    50% { transform: scale(1.05); }
                    100% { transform: scale(1); }
                }
                
                .info-item {
                    transition: all 0.6s ease;
                }
                
                .visit-header {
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
        });
    </script>
</body>
</html>