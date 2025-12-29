<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeriksaan Pasien - Medical Dashboard</title>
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
        .info-card-header.danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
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
        .badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .badge.badge-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }
        .warning-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .treatment-info {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #28a745;
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
        }
        .treatment-info.warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-color: #ffc107;
        }
        .hospitalization-section {
            background: rgba(23, 162, 184, 0.05);
            border-radius: 10px;
            padding: 20px;
            border: 2px dashed #17a2b8;
        }
        .btn-lg {
            padding: 15px 35px;
            font-size: 1.1rem;
            border-radius: 25px;
        }
        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }
        .form-section {
            background: rgba(248, 249, 250, 0.8);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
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
                        <li class="nav-item"><a class="nav-link active" href="{{ route('kunjungan.dokter.index') }}">Proses Kunjungan</a></li>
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
                        <i class="fas fa-stethoscope me-2"></i>
                        Pemeriksaan Pasien
                    </h2>
                    <small class="text-white-50">Isi hasil pemeriksaan dan tentukan perawatan</small>
                </div>
                <a class="btn btn-secondary" href="{{ route('kunjungan.dokter.show', $kunjungan->id) }}">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-12">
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

                    <!-- Date validation warning -->
                    @if(\Carbon\Carbon::now()->toDateString() < \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->toDateString())
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Tanggal kunjungan adalah {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y') }}. 
                        Pemeriksaan belum dapat dilakukan sebelum tanggal tersebut.
                    </div>
                    @endif

                    <!-- Patient Information Card -->
                    <div class="info-card">
                        <div class="info-card-header">
                            <h6 class="mb-0"><i class="fas fa-user-injured me-2"></i> Data Pasien: {{ $kunjungan->pasien->nama }}</h6>
                        </div>
                        <div class="patient-info">
                            <div class="patient-info-item">
                                <strong>Nomor Rekam Medis</strong>
                                <span>{{ $kunjungan->nomorRekamMedis }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Usia</strong>
                                <span>{{ $kunjungan->pasien->usiaPasien ?? 'Tidak diketahui' }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Jenis Kelamin</strong>
                                <span>{{ $kunjungan->pasien->jenisKelamin }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Keluhan</strong>
                                <span>{{ $kunjungan->keluhan }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Tanggal Kunjungan</strong>
                                <span>{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y') }}</span>
                            </div>
                            <div class="patient-info-item">
                                <strong>Jenis Perawatan Saat Ini</strong>
                                <span class="badge badge-info">{{ ucfirst(str_replace('_', ' ', $kunjungan->jenis_perawatan)) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Form Card -->
                    <div class="form-card">
                        <form action="{{ route('kunjungan.dokter.update', $kunjungan->id) }}" method="POST" id="examinationForm">
                            @csrf
                            @method('PUT')

                            <!-- Examination Results -->
                            <div class="info-card">
                                <div class="info-card-header success">
                                    <h6 class="mb-0"><i class="fas fa-clipboard-check me-2"></i> Hasil Pemeriksaan</h6>
                                </div>

                                <div class="form-group">
                                    <label class="form-label"><strong>Penyakit Pasien:</strong></label>
                                    <textarea class="form-control" name="penyakitPasien" rows="3" required>{{ old('penyakitPasien', $riwayat->penyakitPasien ?? '') }}</textarea>
                                    <div class="form-hint">
                                        <i class="fas fa-info-circle"></i>
                                        <span>Deskripsi penyakit yang dialami pasien</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label"><strong>Diagnosa Dokter:</strong></label>
                                    <textarea class="form-control" name="diagnosa_dokter" rows="3">{{ old('diagnosa_dokter', $riwayat->diagnosa_dokter ?? '') }}</textarea>
                                    <div class="form-hint">
                                        <i class="fas fa-stethoscope"></i>
                                        <span>Diagnosa berdasarkan pemeriksaan</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label"><strong>Rencana Perawatan:</strong></label>
                                    <textarea class="form-control" name="perawatan" rows="3">{{ old('perawatan', $riwayat->perawatan ?? '') }}</textarea>
                                    <div class="form-hint">
                                        <i class="fas fa-notes-medical"></i>
                                        <span>Rencana perawatan yang akan dilakukan</span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><strong>Obat yang Diberikan:</strong></label>
                                            <textarea class="form-control" name="obat" rows="3" required>{{ old('obat', $riwayat->obat ?? '') }}</textarea>
                                            <div class="form-hint">
                                                <i class="fas fa-pills"></i>
                                                <span>Jenis obat yang diresepkan</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><strong>Dosis Obat:</strong></label>
                                            <textarea class="form-control" name="dosis" rows="3" required>{{ old('dosis', $riwayat->dosis ?? '') }}</textarea>
                                            <div class="form-hint">
                                                <i class="fas fa-prescription-bottle"></i>
                                                <span>Dosis dan aturan pakai obat</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label"><strong>Status Pasien:</strong></label>
                                            <select class="form-select" name="status" required>
                                                <option value="sakit" {{ (old('status', $riwayat->status ?? '') == 'sakit') ? 'selected' : '' }}>Masih Sakit</option>
                                                <option value="sembuh" {{ (old('status', $riwayat->status ?? '') == 'sembuh') ? 'selected' : '' }}>Sembuh</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="needHospitalization" id="needHospitalization" value="1" 
                                                    {{ (old('needHospitalization') || ($riwayat->ruangan_id ?? false)) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="needHospitalization">
                                                    <strong>Pasien perlu dirawat inap</strong>
                                                </label>
                                            </div>
                                            <div class="form-hint">
                                                <i class="fas fa-bed"></i>
                                                <span>Centang jika pasien memerlukan perawatan rawat inap</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Current Treatment Type Display -->
                            <div class="treatment-info" id="treatmentTypeInfo">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Jenis Perawatan akan diubah menjadi:</strong> 
                                <span id="treatmentTypeText">
                                    {{ (old('needHospitalization') || ($riwayat->ruangan_id ?? false)) ? 'Rawat Inap' : 'Rawat Jalan' }}
                                </span>
                            </div>

                            <!-- Hospitalization Section (initially hidden) -->
                            <div id="hospitalizationSection" class="hospitalization-section" style="display: {{ (old('needHospitalization') || ($riwayat->ruangan_id ?? false)) ? 'block' : 'none' }};">
                                <div class="info-card">
                                    <div class="info-card-header info">
                                        <h6 class="mb-0"><i class="fas fa-bed me-2"></i> Informasi Rawat Inap</h6>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label"><strong>Pilih Ruangan:</strong></label>
                                                <select class="form-select" name="ruangan_id" id="ruanganSelect">
                                                    <option value="">- Pilih Ruangan -</option>
                                                    @foreach($ruangans as $ruangan)
                                                        <option value="{{ $ruangan->id }}" 
                                                            {{ (old('ruangan_id', $riwayat->ruangan_id ?? '') == $ruangan->id) ? 'selected' : '' }}
                                                            data-capacity="{{ $ruangan->dayaTampung }}"
                                                            data-occupancy="{{ $ruangan->getCurrentOccupancy() }}">
                                                            {{ $ruangan->namaRuangan }} ({{ $ruangan->kodeRuangan }}) - 
                                                            Tersedia: {{ $ruangan->getAvailableCapacity() }}/{{ $ruangan->dayaTampung }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <div class="form-hint">
                                                    <i class="fas fa-bed"></i>
                                                    <span>Pilih ruangan untuk perawatan inap</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label"><strong>Tanggal Masuk:</strong></label>
                                                <input type="date" class="form-control" name="tanggalMasuk" 
                                                    value="{{ old('tanggalMasuk', $riwayat->tanggalMasuk ?? date('Y-m-d')) }}"
                                                    min="{{ date('Y-m-d') }}">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label"><strong>Tanggal Keluar:</strong></label>
                                                <input type="date" class="form-control" name="tanggalKeluar" 
                                                    value="{{ old('tanggalKeluar', $riwayat->tanggalKeluar ?? '') }}">
                                                <div class="form-hint">
                                                    <i class="fas fa-calendar-check"></i>
                                                    <span>Isi jika pasien sudah keluar dari perawatan</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="info-card">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="save_as_draft" id="save_as_draft" value="1">
                                    <label class="form-check-label" for="save_as_draft">
                                        <strong>Simpan sebagai draft (belum selesai)</strong>
                                    </label>
                                </div>
                                
                                <div class="text-center">
                                    @if(\Carbon\Carbon::now()->toDateString() >= \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->toDateString())
                                        <button type="submit" class="btn btn-primary btn-lg me-3">
                                            <i class="fas fa-save me-2"></i> Simpan Hasil Pemeriksaan
                                        </button>
                                        <a href="{{ route('kunjungan.dokter.show', $kunjungan->id) }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-times me-2"></i> Batal
                                        </a>
                                    @else
                                        <div class="alert alert-warning">
                                            <i class="fas fa-clock me-2"></i>
                                            Pemeriksaan tidak dapat dilakukan sebelum tanggal kunjungan: 
                                            <strong>{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y') }}</strong>
                                        </div>
                                        <a href="{{ route('kunjungan.dokter.show', $kunjungan->id) }}" class="btn btn-secondary btn-lg">
                                            <i class="fas fa-arrow-left me-2"></i> Kembali
                                        </a>
                                    @endif
                                </div>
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
            // Elements
            const hospitalizationCheckbox = document.getElementById('needHospitalization');
            const hospitalizationSection = document.getElementById('hospitalizationSection');
            const ruanganSelect = document.getElementById('ruanganSelect');
            const treatmentTypeText = document.getElementById('treatmentTypeText');
            const treatmentTypeInfo = document.getElementById('treatmentTypeInfo');
            const form = document.getElementById('examinationForm');
            
            // Check if examination is allowed based on visit date
            const visitDate = new Date('{{ $kunjungan->tanggal_kunjungan }}');
            const today = new Date();
            const canExamine = today.toDateString() >= visitDate.toDateString();
            
            // Disable form if examination is not allowed
            if (!canExamine) {
                const formElements = form.querySelectorAll('input, textarea, select, button[type="submit"]');
                formElements.forEach(element => {
                    if (element.type !== 'button') {
                        element.disabled = true;
                    }
                });
            }
            
            // Toggle hospitalization section and update treatment type
            function toggleHospitalization() {
                if (hospitalizationCheckbox.checked) {
                    hospitalizationSection.style.display = 'block';
                    ruanganSelect.setAttribute('required', 'required');
                    treatmentTypeText.textContent = 'Rawat Inap';
                    treatmentTypeInfo.className = 'treatment-info warning';
                } else {
                    hospitalizationSection.style.display = 'none';
                    ruanganSelect.removeAttribute('required');
                    ruanganSelect.value = ''; // Clear room selection
                    treatmentTypeText.textContent = 'Rawat Jalan';
                    treatmentTypeInfo.className = 'treatment-info';
                }
            }
            
            // Initialize on page load
            toggleHospitalization();
            
            // Event listener for checkbox change
            hospitalizationCheckbox.addEventListener('change', toggleHospitalization);
            
            // Set min date for tanggalKeluar to be after tanggalMasuk
            const tanggalMasukInput = document.querySelector('input[name="tanggalMasuk"]');
            const tanggalKeluarInput = document.querySelector('input[name="tanggalKeluar"]');
            
            if (tanggalMasukInput && tanggalKeluarInput) {
                tanggalMasukInput.addEventListener('change', function() {
                    tanggalKeluarInput.min = this.value;
                    if (tanggalKeluarInput.value && tanggalKeluarInput.value < this.value) {
                        tanggalKeluarInput.value = '';
                    }
                });
                
                // Set initial min value
                if (tanggalMasukInput.value) {
                    tanggalKeluarInput.min = tanggalMasukInput.value;
                }
            }
            
            // Form validation before submit
            form.addEventListener('submit', function(e) {
                if (!canExamine) {
                    e.preventDefault();
                    alert('Pemeriksaan belum dapat dilakukan sebelum tanggal kunjungan.');
                    return false;
                }
                
                if (hospitalizationCheckbox.checked && !ruanganSelect.value) {
                    e.preventDefault();
                    alert('Pilih ruangan untuk perawatan rawat inap.');
                    ruanganSelect.focus();
                    return false;
                }
                
                // Confirm submission
                const isDraft = document.getElementById('save_as_draft').checked;
                const message = isDraft ? 
                    'Simpan sebagai draft? Data masih dapat diubah nanti.' : 
                    'Selesaikan pemeriksaan? Data tidak dapat diubah setelah diselesaikan.';
                    
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });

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