<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\ProfileController;

Route::get('/', [HomeController::class, 'landing'])->name('landing');

// Auth (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Reset Password
    Route::get('/password/forgot', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/password/email', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/password/reset/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

// Authenticated area
Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/'); // Balik ke landing page
    })->name('logout');
    
    Route::get('/home', [HomeController::class, 'home'])->name('home');
    
    // Profile Management - Semua role bisa akses
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Routes untuk Operator dan Dokter saja
    Route::group([], function () {
        // Check role di dalam controller atau view
        
        // CRUD Dokter - Hanya Operator
        Route::resource('dktr', DokterController::class);

        // Hapus dokter dan user
        Route::delete('dktr/{dktr}', [DokterController::class, 'destroy'])
            ->name('dktr.destroy');

        // Hapus dokter saja (pertahankan user)
        Route::delete('dktr/{dktr}/doctor-only', [DokterController::class, 'destroyDoctorOnly'])
            ->name('dktr.destroyDoctorOnly');
        
        // CRUD Ruangan - Hanya Operator  
        Route::resource('ruangan', RuanganController::class);
        
        // CRUD Pasien - Hanya Operator
        Route::prefix('pasiens')->name('pasiens.')->group(function () {
            // Get dokter berdasarkan spesialisasi - gunakan where dengan regex untuk menangani spesialisasi dengan spasi/karakter khusus
            Route::get('ajax/dokter-by-spesialisasi/{spesialisasi}', [PasienController::class, 'getDokterBySpesialisasi'])
                ->where('spesialisasi', '.*')
                ->name('dokter-by-spesialisasi');
            
            // Get ruangan yang tersedia
            Route::get('ajax/ruangan-tersedia', [PasienController::class, 'getRuanganTersedia'])
                ->name('ruangan-tersedia');
            
            // Check Nomor Rekam Medis availability
            Route::post('ajax/check-nomor-rekam-medis', [PasienController::class, 'checkNomorRekamMedis'])
                ->name('check-nomor-rekam-medis');
            
            // Validate tanggal keluar
            Route::post('ajax/validate-tanggal-keluar', [PasienController::class, 'validateTanggalKeluar'])
                ->name('validate-tanggal-keluar');
        });

        // CRUD Pasien - SETELAH AJAX ROUTES
        Route::resource('pasiens', PasienController::class);
        Route::delete('/pasiens/{id}/patient-only', [PasienController::class, 'destroyPatientOnly'])->name('pasiens.destroy.patient.only');
    });
    
    // Routes untuk placeholder (sementara pake href="#")
    Route::get('/kunjungan', function () {
        return view('placeholder', ['title' => 'Kunjungan', 'message' => 'Fitur kunjungan akan segera hadir.']);
    })->name('kunjungan');
    
    Route::get('/proses-kunjungan', function () {
        return view('placeholder', ['title' => 'Proses Kunjungan', 'message' => 'Fitur proses kunjungan akan segera hadir.']);
    })->name('proses-kunjungan');

    // =================================
    // KUNJUNGAN ROUTES - ROLE BASED
    // =================================
    
    // USER/PATIENT ROUTES - Dapat membuat, edit, lihat, dan cancel kunjungan sendiri
    Route::prefix('kunjungan/user')->name('kunjungan.user.')->group(function () {
        Route::get('/', [KunjunganController::class, 'userIndex'])->name('index');
        Route::get('/create', [KunjunganController::class, 'userCreate'])->name('create');
        Route::post('/', [KunjunganController::class, 'userStore'])->name('store');
        Route::get('/{kunjungan}', [KunjunganController::class, 'userShow'])->name('show');
        Route::get('/{kunjungan}/edit', [KunjunganController::class, 'userEdit'])->name('edit');
        Route::put('/{kunjungan}', [KunjunganController::class, 'userUpdate'])->name('update');
        Route::patch('/{kunjungan}/cancel', [KunjunganController::class, 'userCancel'])->name('cancel');
    });

    // OPERATOR ROUTES - Dapat melihat semua kunjungan, assign dokter, approve/reject
    Route::prefix('kunjungan/operator')->name('kunjungan.operator.')->group(function () {
        Route::get('/', [KunjunganController::class, 'operatorIndex'])->name('index');
        Route::get('/{kunjungan}', [KunjunganController::class, 'operatorShow'])->name('show');
        Route::get('/{kunjungan}/edit', [KunjunganController::class, 'operatorEdit'])->name('edit');
        Route::put('/{kunjungan}', [KunjunganController::class, 'operatorUpdate'])->name('update');
        Route::patch('/{kunjungan}/approve', [KunjunganController::class, 'operatorApprove'])->name('approve');
        Route::patch('/{kunjungan}/reject', [KunjunganController::class, 'operatorReject'])->name('reject');
    });

    // DOKTER ROUTES - Dapat melihat kunjungan yang di-assign, mulai pemeriksaan, selesaikan
    Route::prefix('kunjungan/dokter')->name('kunjungan.dokter.')->group(function () {
        Route::get('/', [KunjunganController::class, 'dokterIndex'])->name('index');
        Route::get('/{kunjungan}', [KunjunganController::class, 'dokterShow'])->name('show');
        Route::get('/{kunjungan}/edit', [KunjunganController::class, 'dokterEdit'])->name('edit');
        Route::put('/{kunjungan}', [KunjunganController::class, 'dokterUpdate'])->name('update');
        Route::patch('/{kunjungan}/start', [KunjunganController::class, 'dokterStartExamination'])->name('start');
        Route::patch('/{kunjungan}/complete', [KunjunganController::class, 'dokterComplete'])->name('complete');
    });

    // =================================
    // RIWAYAT ROUTES - Untuk hasil pemeriksaan dokter
    // =================================
    
    // DOKTER ROUTES - Untuk membuat dan mengedit riwayat pemeriksaan
    Route::prefix('riwayat/dokter')->name('riwayat.dokter.')->group(function () {
        Route::get('/create/{kunjungan}', [RiwayatController::class, 'dokterCreate'])->name('create');
        Route::post('/', [RiwayatController::class, 'dokterStore'])->name('store');
        Route::get('/{riwayat}', [RiwayatController::class, 'dokterShow'])->name('show');
        Route::get('/{riwayat}/edit', [RiwayatController::class, 'dokterEdit'])->name('edit');
        Route::put('/{riwayat}', [RiwayatController::class, 'dokterUpdate'])->name('update');
    });

    // USER ROUTES - Untuk melihat riwayat pemeriksaan mereka sendiri
    Route::prefix('riwayat/user')->name('riwayat.user.')->group(function () {
        Route::get('/', [RiwayatController::class, 'userIndex'])->name('index');
        Route::get('/{riwayat}', [RiwayatController::class, 'userShow'])->name('show');
    });

    // OPERATOR/ADMIN ROUTES - Untuk melihat semua riwayat
    Route::prefix('riwayat/operator')->name('riwayat.operator.')->group(function () {
        Route::get('/', [RiwayatController::class, 'operatorIndex'])->name('index');
        Route::get('/{riwayat}', [RiwayatController::class, 'operatorShow'])->name('show');
    });
});
?>