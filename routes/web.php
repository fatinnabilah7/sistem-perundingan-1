<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;

// Authentication Controllers
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AgensiLoginController;
use App\Http\Controllers\Auth\PmoLoginController;
use App\Http\Controllers\Auth\VerificationController;


// Agency-side Controllers
use App\Http\Controllers\Agency\DashboardController as AgencyDashboardController;
use App\Http\Controllers\Agency\PermohonanController as AgencyPermohonanController;
use App\Http\Controllers\Agency\KatalogController as AgencyKatalogController;
use App\Http\Controllers\Agency\PenggunaController as AgencyPenggunaController;
use App\Http\Controllers\Agency\LaporanController as AgencyLaporanController;
use App\Http\Controllers\Agency\SenaraiPermohonanController;
use App\Http\Controllers\Agency\PertanyaanController as AgencyPertanyaanController;

// PMO-side Controllers
use App\Http\Controllers\Pmo\DashboardController as PmoDashboardController;
use App\Http\Controllers\Pmo\PermohonanController as PmoPermohonanController;
use App\Http\Controllers\Pmo\PertanyaanController as PmoPertanyaanController;
use App\Http\Controllers\Pmo\LaporanController as PmoLaporanController;
use App\Http\Controllers\Pmo\SenggaraController as PmoSenggaraController;
use App\Http\Controllers\Pmo\KategoriPermohonanController as PmoKategoriPermohonanController;
use App\Http\Controllers\Pmo\KaedahPelaksanaanController as PmoKaedahPelaksanaanController;
use App\Http\Controllers\Pmo\StatusProjekController as PmoStatusProjekController;
use App\Http\Controllers\Pmo\ImpakController as PmoImpakController;
use App\Http\Controllers\Pmo\KategoriPerkhidmatanController as PmoKategoriPerkhidmatanController;
use App\Http\Controllers\Pmo\PenggunaController as PmoPenggunaController;
use App\Http\Controllers\Pmo\PendaftaranPenggunaController as PmoPendaftaranPenggunaController;
use App\Http\Controllers\Pmo\PendaftaranPmoController as PmoPendaftaranPmoController;
use App\Http\Controllers\Pmo\SenaraiPenggunaController as PmoSenaraiPenggunaController;
use App\Http\Controllers\Pmo\SenaraiPmoController as PmoSenaraiPmoController;
use App\Http\Controllers\Pmo\PersonelController as PmoPersonelController;
use App\Http\Controllers\Pmo\KementerianController as PmoKementerianController;
use App\Http\Controllers\Pmo\AgensiController as PmoAgensiController;
use App\Http\Controllers\Pmo\TemplatSuratController as PmoTemplatSuratController;
use App\Http\Controllers\Pmo\LogReportController as PmoLogReportController;

use App\Http\Controllers\Personel\Auth\LoginController as PersonelLoginController;
use App\Http\Controllers\Personel\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ================== DEFAULT REDIRECT ==================
Route::get('/', function () {
    return redirect()->route('agency.login');
});


// ================== AUTHENTICATION ROUTES ==================

// Agency Auth
Route::get('/agency/login', [AgensiLoginController::class, 'showLoginForm'])
    ->name('agency.login')
    ->middleware('guest:agensi'); // Pastikan guna guest:agensi

Route::post('/agency/login', [AgensiLoginController::class, 'login'])
    ->name('agency.login.post')
    ->middleware('guest:agensi');

Route::post('/agency/logout', [AgensiLoginController::class, 'logout'])
    ->name('agency.logout');

// PMO Auth
Route::get('/pmo/login', [PmoLoginController::class, 'showLoginForm'])
    ->name('pmo.login')
    ->middleware('guest:pmo'); 

Route::post('/pmo/login', [PmoLoginController::class, 'login'])
    ->name('pmo.login.post')
    ->middleware('guest:pmo');



Route::post('/pmo/logout', [PmoLoginController::class, 'logout'])
    ->name('pmo.logout');

Route::get('/pmo/activate/{token}', [PmoPendaftaranPmoController::class, 'activate'])
    ->name('pmo.activate');

    

//User Registration & Activation
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register');
Route::get('/activate', [RegisteredUserController::class, 'activate'])->name('activate');
Route::post('/fetch-agencies', [RegisteredUserController::class, 'fetchAgencies'])->name('fetch.agencies');


Route::get('/verify-email/{token}', function ($token) {
    // 1. Cari pengguna yang mempunyai token tersebut dan belum tamat tempoh
    $user = \App\Models\SppPengguna::where('activation_token', $token)
        ->where('token_expiration', '>=', now())
        ->first();

    // 2. Jika token salah atau tamat tempoh
    if (!$user) {
        return redirect()->route('agency.login')
            ->with('error', 'Pautan pengesahan tidak sah atau telah tamat tempoh.');
    }

    // 3. Kemaskini status akaun
    $user->is_active = 1;
    $user->email_verified_at = now();
    $user->activation_token = null; // Kosongkan token selepas guna
    $user->token_expiration = null;
    $user->save();

    return redirect()->route('agency.login')
        ->with('status', 'Akaun anda telah berjaya diaktifkan! Sila log masuk.');
})->name('verification.verify');

// ================== PERSONEL AUTHENTICATION & ROUTES ==================

Route::prefix('personel')->name('personel.')->group(function () {
    
    Route::post('/logout', [PersonelLoginController::class, 'logout'])->name('logout');


    Route::get('/login', [PersonelLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PersonelLoginController::class, 'login']); 

 

    // Registration
    Route::get('/register', [App\Http\Controllers\Personel\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [App\Http\Controllers\Personel\Auth\RegisterController::class, 'register'])->name('register.post');

    // Forgot Password
    Route::get('/forgot-password', [App\Http\Controllers\Personel\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Personel\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [App\Http\Controllers\Personel\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [App\Http\Controllers\Personel\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

    // Authenticated Personnel Routes
    Route::middleware(['auth:personel'])->group(function () {
        // Dashboard Listing
        Route::get('/dashboard', [App\Http\Controllers\Personel\DashboardController::class, 'index'])->name('dashboard');
        
        // Project Detail & Log Listing
        Route::get('/projek/{id}', [App\Http\Controllers\Personel\ProjekController::class, 'show'])->name('projek.show');
        
             // Submit New Activity Log (The missing route)
        Route::post('/projek/aktiviti', [App\Http\Controllers\Personel\ProjekController::class, 'storeAktiviti'])->name('projek.storeAktiviti');
        Route::get('/laporan', [App\Http\Controllers\Personel\LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [App\Http\Controllers\Personel\LaporanController::class, 'print'])->name('laporan.print');
   Route::prefix('laporan')->name('laporan.')->group(function () {
       Route::get('/keseluruhan', [App\Http\Controllers\Personel\LaporanController::class, 'keseluruhan'])->name('keseluruhan');
    Route::match(['get', 'post'], '/permohonan-status', [LaporanController::class, 'permohonanStatus'])->name('permohonan-status');
        Route::get('/permohonan-status', [LaporanController::class, 'permohonanStatus'])->name('permohonan-status');
        Route::match(['get', 'post'], '/permohonan-agensi', [LaporanController::class, 'permohonanAgensi'])->name('permohonan-agensi');
        //Route::get('/permohonan-agensi', [LaporanController::class, 'permohonanAgensi'])->name('permohonan-agensi');
        Route::match(['get', 'post'], '/projek-personel', [LaporanController::class, 'projekPersonel'])->name('projek-personel');
        Route::match(['get', 'post'], '/statistik-permohonan', [LaporanController::class, 'statistikPermohonan'])->name('statistik-permohonan');
        Route::match(['get', 'post'], '/log-capaian', [LaporanController::class, 'logCapaian'])->name('log-capaian');
        Route::match(['get', 'post'], '/statistik-kementerian', [LaporanController::class, 'statistikKementerian'])->name('statistik-kementerian');
        Route::match(['get', 'post'], '/statistik-skop', [LaporanController::class, 'statistikSkop'])->name('statistik-skop');
        Route::match(['get', 'post'], '/statistik-kategori', [LaporanController::class, 'statistikKategori'])->name('statistik-kategori');
        Route::match(['get', 'post'], '/statistik-kepakaran', [LaporanController::class, 'statistikKepakaran'])->name('statistik-kepakaran');
        Route::match(['get', 'post'], '/statistik-status-perundingan', [LaporanController::class, 'statistikStatusPerundingan'])->name('statistik-status-perundingan');
        Route::match(['get', 'post'], '/statistik-rundingan-nasihat', [LaporanController::class, 'statistikRundinganNasihat'])->name('statistik-rundingan-nasihat');
        Route::match(['get', 'post'], '/aktiviti-projek', [LaporanController::class, 'aktivitiProjek'])->name('aktiviti-projek');
        Route::match(['get', 'post'], '/listing-projek', [LaporanController::class, 'projekPersonelAktiviti'])->name('projek-personel-aktiviti');
        Route::match(['get', 'post'], '/listing-projek', [LaporanController::class, 'projekPersonelAktiviti'])->name('projek-personel-aktiviti');
        Route::get('/projek-detail/{id}', [LaporanController::class, 'showProjekDetail'])->name('projek-detail');

    
    });
});
});






Route::middleware('guest')->group(function () {

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetLinkController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password-final', [PasswordResetLinkController::class, 'resetPassword'])
        ->name('password.update.guest');
});

Route::middleware('guest')->group(function () {

    Route::get('/forgot-password-pmo', [PasswordResetController::class, 'create'])
        ->name('password.request.pmo');

    Route::post('/forgot-password-pmo', [PasswordResetController::class, 'sendResetLink'])
        ->name('password.email.pmo');

    Route::get('/reset-password-pmo/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset.pmo');
       
     Route::post('/reset-password-final-pmo', [PasswordResetController::class, 'resetPassword'])
        ->name('password.update.pmo');
});






// ================== AGENCY ROUTES ==================
Route::middleware(['auth:agensi'])->prefix('agency')->name('agency.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AgencyDashboardController::class, 'index'])->name('dashboard');

    // PERMOHONAN
    Route::prefix('permohonan')->name('permohonan.')->group(function () {
        
        // Senarai & Penapisan
        Route::get('/', [AgencyPermohonanController::class, 'index'])->name('index'); 
        Route::get('/baru', [AgencyPermohonanController::class, 'baru'])->name('baru');
        Route::get('/semakan', [AgencyPermohonanController::class, 'semakan'])->name('semakan');
        Route::get('/disokong', [AgencyPermohonanController::class, 'disokong'])->name('disokong');
        Route::get('/tidak-disokong', [AgencyPermohonanController::class, 'tidakDisokong'])->name('tidakDisokong');
        Route::post('/fetch-projects', [AgencyPermohonanController::class, 'fetchProjects'])->name('fetchProjects');

        // CRUD
        Route::get('/create', [AgencyPermohonanController::class, 'create'])->name('create');
        Route::post('/', [AgencyPermohonanController::class, 'store'])->name('store'); 
        Route::get('/{id}', [AgencyPermohonanController::class, 'show'])->name('show'); 
        Route::put('/{id}', [AgencyPermohonanController::class, 'update'])->name('update');
        
        
        // Fail
        Route::delete('/file/{fileId}', [AgencyPermohonanController::class, 'destroyFile'])->name('file.destroy');
    });


    // KATALOG
    Route::prefix('katalog')->name('katalog.')->group(function () {
        Route::get('/kategoriPermohonan', [AgencyKatalogController::class, 'kategoriPermohonan'])->name('kategoriPermohonan');
        Route::get('/index', [AgencyKatalogController::class, 'index'])->name('index');
    });

    // LAPORAN
    Route::get('/laporan/index', [AgencyLaporanController::class, 'index'])->name('laporan.index');

    // PENGGUNA
    Route::prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/semakan', [AgencyPenggunaController::class, 'index'])->name('semakan');
        
        // Profil
        Route::get('/profil', [AgencyPenggunaController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [AgencyPenggunaController::class, 'update'])->name('profil.update');

        // Kata Laluan
        Route::get('/kata-laluan', [AgencyPenggunaController::class, 'passwordEdit'])->name('password.edit');
        Route::put('/kata-laluan', [AgencyPenggunaController::class, 'passwordUpdate'])->name('password.update');
     

    });

    // PERTANYAAN / ADUAN
    Route::prefix('pertanyaan')->name('pertanyaan.')->group(function () {
        Route::get('/index', [AgencyPertanyaanController::class, 'index'])->name('index');
        Route::get('/create', [AgencyPertanyaanController::class, 'create'])->name('create');
        Route::post('/store', [AgencyPertanyaanController::class, 'store'])->name('store');
        Route::get('/{id}', [AgencyPertanyaanController::class, 'show'])->name('show');
        Route::put('/{id}', [AgencyPertanyaanController::class, 'update'])->name('update');
    });
});

// ================== PMO ROUTES ==================
Route::middleware('auth:pmo')->prefix('pmo')->name('pmo.')->group(function () {


    // Dashboard
    Route::get('/dashboard', [PmoDashboardController::class, 'index'])->name('dashboard');

    // Permohonan
    // Route::prefix('permohonan')->name('permohonan.')->group(function () {
    //     Route::get('/', [PmoPermohonanController::class, 'index'])->name('index');
    //     Route::get('/create', [PmoPermohonanController::class, 'create'])->name('create');
    //     Route::post('/', [PmoPermohonanController::class, 'store'])->name('store');
    //     Route::post('/fetchAgencies', [PmoPermohonanController::class, 'fetchAgencies'])->name('fetchAgencies');
     //    Route::post('/fetchProjects', [PmoPermohonanController::class, 'fetchProjects'])->name('fetchProjects');
    // });

     //Route::get('personnel-by-category/{skopId}', [PmoPermohonanController::class, 'fetchPersonnelByCategory'])->name('personnel.by_category');
    //Route::get('assigned-personnel/{permohonan}', [PmoPermohonanController::class, 'fetchAssignedPersonnel'])->name('assigned_personnel');

    Route::get('/laporan', function () {
        return view('pmo.laporan.index');
    })->name('laporan.index');

      Route::prefix('permohonan')->name('permohonan.')->group(function () {
        Route::get('/', [PmoPermohonanController::class, 'index'])->name('index');
        Route::get('/create', [PmoPermohonanController::class, 'create'])->name('create');
        Route::post('/', [PmoPermohonanController::class, 'store'])->name('store');
        Route::get('/{permohonan}', [PmoPermohonanController::class, 'show'])->name('show');
        Route::put('/{permohonan}', [PmoPermohonanController::class, 'update'])->name('update');
        Route::post('/fetchAgencies', [PmoPermohonanController::class, 'fetchAgencies'])->name('fetchAgencies');
         Route::post('/fetchProjects', [PmoPermohonanController::class, 'fetchProjects'])->name('fetchProjects');
         Route::post('/{permohonan}', [PmoPermohonanController::class, 'process'])->name('process');
Route::post('/permohonan/fetch-agencies', [App\Http\Controllers\Agency\PermohonanController::class, 'fetchAgencies'])
    ->name('agency.permohonan.fetchAgencies');
         
         
   
    });

       // Laluan untuk personel berdasarkan Skop/Kategori (untuk modal PMO)
    Route::get('personnel-by-category/{skopId}', [PmoPermohonanController::class, 'fetchPersonnelByCategory'])->name('personnel.by_category');
    
    // Laluan untuk personel yang sudah ditugaskan pada permohonan ini
    Route::get('assigned-personnel/{permohonan}', [PmoPermohonanController::class, 'fetchAssignedPersonnel'])->name('assigned.personnel');
    




    // Pertanyaan / Aduan
    Route::prefix('pertanyaan-aduan')->name('pertanyaan-aduan.')->group(function () {
        Route::get('/', [PmoPertanyaanController::class, 'index'])->name('index');
        Route::get('/create', [PmoPertanyaanController::class, 'create'])->name('create');
        Route::post('/', [PmoPertanyaanController::class, 'store'])->name('store');
        Route::get('/{pertanyaan_aduan}', [PmoPertanyaanController::class, 'show'])->name('show');
        Route::post('/fetch-agensi', [PmoPertanyaanController::class, 'fetchAgensi'])->name('fetchAgensi');
        Route::put('/{pertanyaan_aduan}', [PmoPertanyaanController::class, 'update'])->name('update');
        Route::post('/{pertanyaan_aduan}/toggle-faq', [PmoPertanyaanController::class, 'toggleFaq'])->name('toggleFaq');

});

 
    
    // Laporan & Statistik
    Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::match(['get', 'post'], '/permohonan-status', [PmoLaporanController::class, 'permohonanStatus'])->name('permohonan-status');
        Route::get('/permohonan-status', [PmoLaporanController::class, 'permohonanStatus'])->name('permohonan-status');
        Route::match(['get', 'post'], '/permohonan-agensi', [PmoLaporanController::class, 'permohonanAgensi'])->name('permohonan-agensi');
        //Route::get('/permohonan-agensi', [PmoLaporanController::class, 'permohonanAgensi'])->name('permohonan-agensi');
        Route::match(['get', 'post'], '/projek-personel', [PmoLaporanController::class, 'projekPersonel'])->name('projek-personel');
        Route::match(['get', 'post'], '/statistik-permohonan', [PmoLaporanController::class, 'statistikPermohonan'])->name('statistik-permohonan');
        //Route::match(['get', 'post'], '/log-capaian', [PmoLaporanController::class, 'logCapaian'])->name('log-capaian');
        Route::match(['get', 'post'], '/statistik-kementerian', [PmoLaporanController::class, 'statistikKementerian'])->name('statistik-kementerian');
        Route::match(['get', 'post'], '/statistik-skop', [PmoLaporanController::class, 'statistikSkop'])->name('statistik-skop');
        Route::match(['get', 'post'], '/statistik-kategori', [PmoLaporanController::class, 'statistikKategori'])->name('statistik-kategori');
        Route::match(['get', 'post'], '/statistik-kepakaran', [PmoLaporanController::class, 'statistikKepakaran'])->name('statistik-kepakaran');
        Route::match(['get', 'post'], '/statistik-status-perundingan', [PmoLaporanController::class, 'statistikStatusPerundingan'])->name('statistik-status-perundingan');
        Route::match(['get', 'post'], '/statistik-rundingan-nasihat', [PmoLaporanController::class, 'statistikRundinganNasihat'])->name('statistik-rundingan-nasihat');
        Route::match(['get', 'post'], '/aktiviti-projek', [PmoLaporanController::class, 'aktivitiProjek'])->name('aktiviti-projek');
        Route::match(['get', 'post'], '/listing-projek', [PmoLaporanController::class, 'projekPersonelAktiviti'])->name('projek-personel-aktiviti');
        Route::get('/projek-detail/{id}', [PmoLaporanController::class, 'showProjekDetail'])->name('projek-detail');
        
        //Route::get('laporan/log-capaian', [PmoLogReportController::class, 'index'])->name('log.index');

    });

    Route::get('laporan/log-capaian', [PmoLogReportController::class, 'index'])->name('log.index');




    // Senggara Rekod
    Route::prefix('senggara')->name('senggara.')->group(function () {

    
        Route::resource('projek', PmoSenggaraController::class)->except(['show']);
        Route::post('projek/fetch-agensi', [PmoSenggaraController::class, 'fetchAgensi'])->name('projek.fetchAgensi');

        
        // Kategori Permohonan CRUD
        Route::resource('kategori-permohonan', PmoKategoriPermohonanController::class)->except(['show']);

        // Kaedah Pelaksanaan CRUD
        Route::resource('kaedah-pelaksanaan', PmoKaedahPelaksanaanController::class)->except(['show']);
        
        // Status Projek CRUD
        Route::resource('status-projek', PmoStatusProjekController::class)->except(['show']);

       // Status Impak CRUD
        Route::resource('impak', PmoImpakController::class)->except(['show']);

        // Kategori Perkhidmatan CRUD
        Route::resource('kategori-perkhidmatan', PmoKategoriPerkhidmatanController::class)->except(['show']);

        // Pendaftaran Pengguna CRUD
        Route::resource('pendaftaran-pengguna', PmoPendaftaranPenggunaController::class)->except(['show']);
        Route::post('pendaftaran-pengguna/fetch-agensi', [PmoPendaftaranPenggunaController::class, 'fetchAgensi'])->name('pendaftaran-pengguna.fetchAgensi');

        // Pendaftaran PMO CRUD
        Route::resource('pendaftaran-pmo', PmoPendaftaranPmoController::class)->except(['show']);

          // Senarai Pengguna CRUD
        Route::resource('senarai-pengguna', PmoSenaraiPenggunaController::class)->except(['show']);
        Route::patch('/senarai-pengguna/{pengguna}/toggle-status', [PmoSenaraiPenggunaController::class, 'toggleStatus'])->name('senarai-pengguna.toggleStatus');
   
                  // Senarai PMO CRUD
        Route::resource('senarai-pmo', PmoSenaraiPmoController::class)->except(['show']);
        Route::patch('/senarai-pmo/{pmo}/toggle-status', [PmoSenaraiPmoController::class, 'toggleStatus'])->name('senarai-pmo.toggleStatus');

                    // Senarai Personel CRUD
        Route::resource('personel', PmoPersonelController::class)->except(['show']);
          Route::patch('/personel/{personel}/toggle-status', [PmoPersonelController::class, 'toggleStatus'])->name('personel.toggleStatus');


               // Senarai Kementerian CRUD
        Route::resource('kementerian', PmoKementerianController::class)->except(['show']);
        Route::patch('/kementerian/{kementerian}/toggle-status', [PmoKementerianController::class, 'toggleStatus'])->name('kementerian.toggleStatus');
       
              // Senarai Agensi CRUD
        Route::resource('agensi', PmoAgensiController::class)->except(['show']);
        Route::patch('/agensi/{agensi}/toggle-status', [PmoAgensiController::class, 'toggleStatus'])->name('agensi.toggleStatus');
       
         // Templat Surat
        Route::get('templat-surat', [PmoTemplatSuratController::class, 'index'])->name('templat-surat.index');

   
   
    });




    // Pengguna
    Route::prefix('pengguna')->name('pengguna.')->group(function () {
        Route::get('/profil', [PmoPenggunaController::class, 'profil'])->name('profil');
        Route::patch('/profil', [PmoPenggunaController::class, 'updateProfil'])->name('profil.update');
        Route::get('/kata-laluan', [PmoPenggunaController::class, 'kataLaluan'])->name('kata-laluan');
        Route::put('/kata-laluan', [PmoPenggunaController::class, 'updateKataLaluan'])->name('kata-laluan.update');
    });
});

// ================== GENERAL PROFILE ROUTES ==================
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Load default Breez/Fortify auth routes if they exist
if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}

