<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\LokasiSampahController;
use App\Http\Controllers\LaporanSampahController;
use App\Models\LokasiSampah;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\KMeansController;
use App\Http\Controllers\AnalisisKMeansController;
use App\Http\Controllers\LaporanAnalisisController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Auth\RegisterController;


Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('landing');
});

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::get('/register', function () {
return view('auth.register');
    })->name('register');

Route::get('/daftar', [RegisterController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');

Route::post('/daftar', [RegisterController::class, 'register'])
    ->middleware('guest')
    ->name('register.process');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

 Route::middleware('auth')->group(function () {

    // Profil Pengguna
    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    
if ($role === 'admin') {

    $total_data_sampah = \App\Models\Dataset::count();

    // Data grafik jumlah sampah per bulan
$data_bulanan = \App\Models\Dataset::selectRaw(
    'MONTH(tanggal_pengamatan) as bulan, COUNT(*) as total'
)
    ->whereNotNull('tanggal_pengamatan')
    ->groupByRaw('MONTH(tanggal_pengamatan)')
    ->pluck('total', 'bulan')
    ->toArray();

// Menyiapkan data Januari sampai Desember
$grafik_bulanan = [];

for ($bulan = 1; $bulan <= 12; $bulan++) {
    $grafik_bulanan[] = (int) ($data_bulanan[$bulan] ?? 0);
}

// Statistik data sampah berdasarkan wilayah
$data_wilayah = \App\Models\Dataset::selectRaw('wilayah, COUNT(*) as total')
    ->whereNotNull('wilayah')
    ->groupBy('wilayah')
    ->orderBy('wilayah')
    ->get();

$label_wilayah = $data_wilayah->pluck('wilayah');
$jumlah_wilayah = $data_wilayah->pluck('total');

    // Mengambil 5 data sampah terbaru
$data_terbaru = \App\Models\Dataset::orderByDesc('tanggal_pengamatan')
    ->take(5)
    ->get();

    // Data grafik berdasarkan jenis sampah
$data_jenis_sampah = \App\Models\Dataset::selectRaw(
        'jenis_sampah, COUNT(*) as total'
    )
    ->groupBy('jenis_sampah')
    ->get();

    // Data grafik berdasarkan bulan pengamatan
$data_per_bulan = \App\Models\Dataset::selectRaw(
        'MONTH(tanggal_pengamatan) as bulan, COUNT(*) as total'
    )
    ->whereYear('tanggal_pengamatan', now()->year)
    ->groupByRaw('MONTH(tanggal_pengamatan)')
    ->pluck('total', 'bulan');

$data_grafik = [];

for ($bulan = 1; $bulan <= 12; $bulan++) {
    $data_grafik[] = (int) ($data_per_bulan[$bulan] ?? 0);
}

    $total_lokasi = \App\Models\LokasiSampah::count();

    $lokasi_sampah = LokasiSampah::with(['wilayah', 'jenisSampah'])
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->get();

    // Statistik laporan sampah
    $total_laporan = \App\Models\LaporanSampah::count();

    $menunggu = \App\Models\LaporanSampah::where('status', 'Menunggu')->count();

    $diverifikasi = \App\Models\LaporanSampah::where('status', 'Diverifikasi')->count();

    $ditangani = \App\Models\LaporanSampah::where('status', 'Ditangani')->count();

    $selesai = \App\Models\LaporanSampah::where('status', 'Selesai')->count();

    $laporan_terbaru = \App\Models\LaporanSampah::latest()
    ->take(5)
    ->get();

    return view('dashboard', compact(
    'lokasi_sampah',
    'total_laporan',
    'menunggu',
    'diverifikasi',
    'ditangani',
    'selesai',
    'total_data_sampah',
    'total_lokasi',
    'data_grafik',
    'data_jenis_sampah',
    'data_terbaru',
    'laporan_terbaru',
    'grafik_bulanan',
    'label_wilayah',
    'jumlah_wilayah'
    ));
}


   if ($role === 'petugas') {

    $total_laporan = \App\Models\LaporanSampah::count();

    $menunggu = \App\Models\LaporanSampah::where('status', 'Menunggu')->count();

    $diverifikasi = \App\Models\LaporanSampah::where('status', 'Diverifikasi')->count();

    $ditangani = \App\Models\LaporanSampah::where('status', 'Ditangani')->count();

    $selesai = \App\Models\LaporanSampah::where('status', 'Selesai')->count();

    $laporan_terbaru = \App\Models\LaporanSampah::latest()
        ->take(5)
        ->get();

    return view('petugas.dashboard', compact(
        'total_laporan',
        'menunggu',
        'diverifikasi',
        'ditangani',
        'selesai',
        'laporan_terbaru'
    ));
    }   

    if ($role === 'masyarakat') {

    $user_id = auth()->id();

    $total_laporan = \App\Models\LaporanSampah::where('user_id', $user_id)->count();

    $menunggu = \App\Models\LaporanSampah::where('user_id', $user_id)
        ->where('status', 'Menunggu')
        ->count();

    $diverifikasi = \App\Models\LaporanSampah::where('user_id', $user_id)
        ->where('status', 'Diverifikasi')
        ->count();

    $ditangani = \App\Models\LaporanSampah::where('user_id', $user_id)
        ->where('status', 'Ditangani')
        ->count();

    $selesai = \App\Models\LaporanSampah::where('user_id', $user_id)
        ->where('status', 'Selesai')
        ->count();

    $laporan_terbaru = \App\Models\LaporanSampah::where('user_id', $user_id)
        ->latest()
        ->take(5)
        ->get();

    return view('masyarakat.dashboard', compact(
        'total_laporan',
        'menunggu',
        'diverifikasi',
        'ditangani',
        'selesai',
        'laporan_terbaru'
    ));
    }

    abort(403, 'Role pengguna tidak dikenali.');

})->name('dashboard');

    Route::middleware('role:admin')->group(function () {

        Route::resource('wilayah', WilayahController::class);
        Route::resource('jenis_sampah', JenisSampahController::class);
        Route::resource('lokasi_sampah', LokasiSampahController::class);
        Route::get('/peta-persebaran', [App\Http\Controllers\PetaPersebaranController::class, 'index'])
    ->name('peta_persebaran.index');
        Route::resource('dataset', DatasetController::class);
        Route::get('/dataset-import', [DatasetController::class, 'import'])
    ->name('dataset.import');

Route::post('/dataset-import', [DatasetController::class, 'importStore'])
    ->name('dataset.import.store');

    Route::get('/analisis-kmeans', [KMeansController::class, 'index'])
    ->name('analisis_kmeans.index');

    Route::post('/analisis-kmeans', [AnalisisKMeansController::class, 'proses'])
    ->name('analisis_kmeans.proses');

    Route::get('/hasil-kmeans', [AnalisisKMeansController::class, 'hasil'])
    ->name('analisis_kmeans.hasil');

    
    Route::get('/laporan-analisis/cetak-pdf', [LaporanAnalisisController::class, 'cetakPdf'])
    ->name('laporan_analisis.pdf');

    Route::resource('pengguna', UserController::class);


    });

    // Route laporan untuk masyarakat
Route::middleware('role:masyarakat')->group(function () {

    Route::get('/laporan_sampah/create', [LaporanSampahController::class, 'create'])
        ->name('laporan_sampah.create');

    Route::post('/laporan_sampah', [LaporanSampahController::class, 'store'])
        ->name('laporan_sampah.store');

    Route::get('/laporan-saya', [LaporanSampahController::class, 'laporanSaya'])
    ->name('laporan_sampah.saya');

    Route::get('/laporan-saya/{laporan_sampah}', [LaporanSampahController::class, 'show'])
    ->name('laporan_sampah.show');

});

// Route khusus Petugas
Route::middleware('role:petugas')->group(function () {

    Route::get('/petugas/laporan-masuk', [LaporanSampahController::class, 'laporanMasuk'])
        ->name('petugas.laporan_masuk');

    Route::get('/petugas/laporan-masuk/{laporan_sampah}', [LaporanSampahController::class, 'show'])
        ->name('petugas.laporan_masuk.show');

    Route::post('/petugas/laporan-masuk/{laporan_sampah}/verifikasi', [LaporanSampahController::class, 'verifikasi'])
    ->name('petugas.laporan_masuk.verifikasi');

    Route::get('/petugas/penanganan-laporan', [LaporanSampahController::class, 'penanganan'])
    ->name('petugas.penanganan');

    Route::put('/petugas/penanganan-laporan/{laporan_sampah}', [LaporanSampahController::class, 'updatePenanganan'])
    ->name('petugas.penanganan.update');

    Route::get('/petugas/riwayat-selesai', [LaporanSampahController::class, 'riwayatSelesai'])
    ->name('petugas.riwayat_selesai');

    Route::get('/petugas/peta-persebaran', [App\Http\Controllers\PetaPersebaranController::class, 'index'])
    ->name('petugas.peta_persebaran');

});

// Route laporan untuk admin
Route::middleware('role:admin')->group(function () {

    Route::get('/laporan_sampah', [LaporanSampahController::class, 'index'])
        ->name('laporan_sampah.index');

    Route::get('/laporan_sampah/{laporan_sampah}', [LaporanSampahController::class, 'show'])
        ->name('laporan_sampah.show');

    Route::get('/laporan_sampah/{laporan_sampah}/edit', [LaporanSampahController::class, 'edit'])
        ->name('laporan_sampah.edit');

    Route::put('/laporan_sampah/{laporan_sampah}', [LaporanSampahController::class, 'update'])
        ->name('laporan_sampah.update');

    Route::delete('/laporan_sampah/{laporan_sampah}', [LaporanSampahController::class, 'destroy'])
        ->name('laporan_sampah.destroy');

});

});