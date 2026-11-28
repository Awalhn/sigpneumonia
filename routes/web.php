<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/pemetaan', [PageController::class, 'pemetaan'])->name('pemetaan');
Route::get('/api/pemetaan/filter', [PageController::class, 'apiFilterData'])->name('pemetaan.api_filter');
Route::get('/api/beranda-statistik', [PageController::class, 'apiBerandaStatistik'])->name('beranda.api_statistik');
Route::get('/grafik', [PageController::class, 'grafik'])->name('grafik');
Route::get('/api/grafik/filter', [PageController::class, 'apiGrafikFilter'])->name('grafik.api_filter');
Route::get('/artikel', [PageController::class, 'artikel'])->name('artikel');
Route::get('/artikel/{slug}', [PageController::class, 'artikelDetail'])->name('artikel.detail');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/login', [PageController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'authenticate'])->name('login.action');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);

// Impersonation Routes (Akses khusus switch mode)
Route::middleware(['auth'])->group(function () {
    Route::post('/impersonate/{id}', [\App\Http\Controllers\AuthController::class, 'impersonate'])->name('impersonate');
    Route::post('/stop-impersonate', [\App\Http\Controllers\AuthController::class, 'stopImpersonate'])->name('stop_impersonate');
});

// Superadmin Routes
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\SuperadminController::class, 'index'])->name('dashboard');

    // Master Data - User (Superadmin)
    Route::get('/user', [\App\Http\Controllers\SuperadminController::class, 'user'])->name('user');
    Route::post('/user', [\App\Http\Controllers\SuperadminController::class, 'storeUser'])->name('user.store');
    Route::put('/user/{id}', [\App\Http\Controllers\SuperadminController::class, 'updateUser'])->name('user.update');
    Route::delete('/user/{id}', [\App\Http\Controllers\SuperadminController::class, 'destroyUser'])->name('user.destroy');

    // Master Data - Puskesmas (Superadmin)
    Route::get('/puskesmas', [\App\Http\Controllers\SuperadminController::class, 'puskesmas'])->name('puskesmas');
    Route::post('/puskesmas', [\App\Http\Controllers\DinkesController::class, 'storePuskesmas'])->name('puskesmas.store');
    Route::put('/puskesmas/{id}', [\App\Http\Controllers\DinkesController::class, 'updatePuskesmas'])->name('puskesmas.update');
    Route::delete('/puskesmas/{id}', [\App\Http\Controllers\DinkesController::class, 'destroyPuskesmas'])->name('puskesmas.destroy');

    // Backup Database (Superadmin)
    Route::get('/backup', [\App\Http\Controllers\SuperadminController::class, 'backupIndex'])->name('backup');
    Route::post('/backup/run', [\App\Http\Controllers\SuperadminController::class, 'runBackup'])->name('backup.run');
    Route::get('/backup/download/{filename}', [\App\Http\Controllers\SuperadminController::class, 'downloadBackup'])->name('backup.download');
    Route::delete('/backup/{filename}', [\App\Http\Controllers\SuperadminController::class, 'deleteBackup'])->name('backup.destroy');

    // Audit Trail / Log Aktivitas Sistem (Superadmin)
    Route::get('/audit-trail', [\App\Http\Controllers\SuperadminController::class, 'auditTrail'])->name('audit_trail');
});

// Dinkes Routes
Route::middleware(['auth', 'role:dinkes'])->prefix('dinkes')->name('dinkes.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DinkesController::class, 'index'])->name('dashboard');
    Route::get('/standar-cakupan', [\App\Http\Controllers\DinkesController::class, 'indikator'])->name('indikator');
    Route::post('/standar-cakupan', [\App\Http\Controllers\DinkesController::class, 'storeIndikator'])->name('indikator.store');
    Route::put('/standar-cakupan/{id}', [\App\Http\Controllers\DinkesController::class, 'updateIndikator'])->name('indikator.update');
    Route::delete('/standar-cakupan/{id}', [\App\Http\Controllers\DinkesController::class, 'destroyIndikator'])->name('indikator.destroy');

    // Master Data - Puskesmas & User (Dialihkan ke Superadmin)
    Route::get('/puskesmas', function () {
        if (auth()->user()->isSuperadmin()) {
            return redirect()->route('superadmin.puskesmas');
        }
        return redirect()->route('dinkes.dashboard')->with('error', 'Halaman kelola Puskesmas sekarang dikelola oleh Superadmin.');
    });
    Route::get('/user', function () {
        if (auth()->user()->isSuperadmin()) {
            return redirect()->route('superadmin.user');
        }
        return redirect()->route('dinkes.dashboard')->with('error', 'Halaman kelola User sekarang dikelola oleh Superadmin.');
    });

    // Master Data - Kepadatan Penduduk
    Route::get('/kepadatan-penduduk', [\App\Http\Controllers\DinkesController::class, 'kepadatan'])->name('kepadatan');
    Route::post('/kepadatan-penduduk/tahun', [\App\Http\Controllers\DinkesController::class, 'storeTahunKepadatan'])->name('kepadatan.store_tahun');
    Route::get('/kepadatan-penduduk/{tahun}/edit', [\App\Http\Controllers\DinkesController::class, 'editKepadatan'])->name('kepadatan.edit');
    Route::put('/kepadatan-penduduk/{tahun}', [\App\Http\Controllers\DinkesController::class, 'updateKepadatan'])->name('kepadatan.update');
    Route::delete('/kepadatan-penduduk/{tahun}', [\App\Http\Controllers\DinkesController::class, 'destroyKepadatanTahun'])->name('kepadatan.destroy_tahun');

    // Master Data - Target Penemuan Kasus Pneumonia
    Route::get('/target-penemuan-kasus', [\App\Http\Controllers\DinkesController::class, 'targetPenemuanKasus'])->name('target_kasus');
    Route::post('/target-penemuan-kasus/tahun', [\App\Http\Controllers\DinkesController::class, 'storeTahunTargetPenemuanKasus'])->name('target_kasus.store_tahun');
    Route::get('/target-penemuan-kasus/{tahun}/edit', [\App\Http\Controllers\DinkesController::class, 'editTargetPenemuanKasus'])->name('target_kasus.edit');
    Route::put('/target-penemuan-kasus/{tahun}', [\App\Http\Controllers\DinkesController::class, 'updateTargetPenemuanKasus'])->name('target_kasus.update');
    Route::delete('/target-penemuan-kasus/{tahun}', [\App\Http\Controllers\DinkesController::class, 'destroyTargetPenemuanKasusTahun'])->name('target_kasus.destroy_tahun');

    // Master Data - Populasi Balita per Puskesmas
    Route::get('/populasi-balita', [\App\Http\Controllers\DinkesController::class, 'populasiBalita'])->name('populasi');
    Route::post('/populasi-balita/tahun', [\App\Http\Controllers\DinkesController::class, 'storeTahunPopulasiBalita'])->name('populasi.store_tahun');
    Route::get('/populasi-balita/{tahun}/edit', [\App\Http\Controllers\DinkesController::class, 'editPopulasiBalita'])->name('populasi.edit');
    Route::put('/populasi-balita/{tahun}', [\App\Http\Controllers\DinkesController::class, 'updatePopulasiBalita'])->name('populasi.update');
    Route::delete('/populasi-balita/{tahun}', [\App\Http\Controllers\DinkesController::class, 'destroyPopulasiBalitaTahun'])->name('populasi.destroy_tahun');

    // Master Data - Artikel & Berita
    Route::get('/artikel', [\App\Http\Controllers\DinkesController::class, 'artikel'])->name('artikel');
    Route::get('/artikel/tambah', [\App\Http\Controllers\DinkesController::class, 'createArtikel'])->name('artikel.create');
    Route::post('/artikel', [\App\Http\Controllers\DinkesController::class, 'storeArtikel'])->name('artikel.store');
    Route::get('/artikel/{id}/edit', [\App\Http\Controllers\DinkesController::class, 'editArtikel'])->name('artikel.edit');
    Route::put('/artikel/{id}', [\App\Http\Controllers\DinkesController::class, 'updateArtikel'])->name('artikel.update');
    Route::delete('/artikel/{id}', [\App\Http\Controllers\DinkesController::class, 'destroyArtikel'])->name('artikel.destroy');

    // Data Kasus - Kasus Pneumonia pada Balita
    Route::get('/kasus-pneumonia', [\App\Http\Controllers\DinkesController::class, 'kasusPneumonia'])->name('kasus_pneumonia');
    Route::post('/kasus-pneumonia/tahun', [\App\Http\Controllers\DinkesController::class, 'storeTahunKasusPneumonia'])->name('kasus_pneumonia.store_tahun');
    Route::get('/kasus-pneumonia/{tahun}', [\App\Http\Controllers\DinkesController::class, 'bulanKasusPneumonia'])->name('kasus_pneumonia.bulan');
    Route::get('/kasus-pneumonia/{tahun}/rekapan', [\App\Http\Controllers\DinkesController::class, 'rekapanKasusPneumoniaTahun'])->name('kasus_pneumonia.rekapan');
    Route::get('/kasus-pneumonia/{tahun}/edit', function ($tahun) {
        return redirect()->route('dinkes.kasus_pneumonia.bulan', $tahun);
    });
    Route::get('/kasus-pneumonia/{tahun}/{bulan}/edit', [\App\Http\Controllers\DinkesController::class, 'editKasusPneumoniaBulan'])->name('kasus_pneumonia.edit_bulan');
    Route::put('/kasus-pneumonia/{tahun}/{bulan}', [\App\Http\Controllers\DinkesController::class, 'updateKasusPneumoniaBulan'])->name('kasus_pneumonia.update_bulan');
    Route::post('/kasus-pneumonia/{tahun}/verifikasi', [\App\Http\Controllers\DinkesController::class, 'toggleVerifikasiKasusPneumonia'])->name('kasus_pneumonia.verifikasi');
    Route::delete('/kasus-pneumonia/{tahun}', [\App\Http\Controllers\DinkesController::class, 'destroyKasusPneumoniaTahun'])->name('kasus_pneumonia.destroy_tahun');

    // Data Faktor Risiko
    Route::get('/faktor-risiko/{tipe}', [\App\Http\Controllers\DinkesController::class, 'faktorRisiko'])->name('faktor_risiko');
    Route::post('/faktor-risiko/{tipe}/tahun', [\App\Http\Controllers\DinkesController::class, 'storeTahunFaktorRisiko'])->name('faktor_risiko.store_tahun');
    Route::get('/faktor-risiko/{tipe}/{tahun}/edit', [\App\Http\Controllers\DinkesController::class, 'editFaktorRisiko'])->name('faktor_risiko.edit');
    Route::put('/faktor-risiko/{tipe}/{tahun}', [\App\Http\Controllers\DinkesController::class, 'updateFaktorRisiko'])->name('faktor_risiko.update');
    Route::post('/faktor-risiko/{tipe}/{tahun}/verifikasi', [\App\Http\Controllers\DinkesController::class, 'toggleVerifikasiFaktorRisiko'])->name('faktor_risiko.verifikasi');
    Route::delete('/faktor-risiko/{tipe}/{tahun}', [\App\Http\Controllers\DinkesController::class, 'destroyFaktorRisikoTahun'])->name('faktor_risiko.destroy_tahun');

    // Pengaturan Deadline Pengisian Data
    Route::post('/deadline/store', [\App\Http\Controllers\DinkesController::class, 'storeDeadline'])->name('deadline.store');
    Route::post('/deadline/toggle-unlock', [\App\Http\Controllers\DinkesController::class, 'toggleUnlockDeadline'])->name('deadline.toggle_unlock');

    // Laporan Dinkes
    Route::get('/laporan/kasus', [\App\Http\Controllers\LaporanController::class, 'kasus'])->name('laporan.kasus');
    Route::get('/laporan/kasus/api-table', [\App\Http\Controllers\LaporanController::class, 'apiKasusTable'])->name('laporan.kasus.api_table');
    Route::get('/laporan/kasus/api-grafik', [\App\Http\Controllers\LaporanController::class, 'apiKasusGrafik'])->name('laporan.kasus.api_grafik');
    Route::get('/laporan/kasus/api-map-sebaran', [\App\Http\Controllers\LaporanController::class, 'apiKasusMapSebaran'])->name('laporan.kasus.api_map_sebaran');
    Route::get('/laporan/kasus/api-map-cakupan', [\App\Http\Controllers\LaporanController::class, 'apiKasusMapCakupan'])->name('laporan.kasus.api_map_cakupan');
    Route::get('/laporan/risiko', [\App\Http\Controllers\LaporanController::class, 'risiko'])->name('laporan.risiko');
    Route::get('/laporan/risiko/api-table', [\App\Http\Controllers\LaporanController::class, 'apiRisikoTable'])->name('laporan.risiko.api_table');
    Route::get('/laporan/prioritas', [\App\Http\Controllers\LaporanController::class, 'prioritas'])->name('laporan.prioritas');
    Route::get('/laporan/prioritas/api-table', [\App\Http\Controllers\LaporanController::class, 'apiPrioritasTable'])->name('laporan.prioritas.api_table');
});

// Puskesmas Routes
Route::middleware(['auth', 'role:puskesmas'])->prefix('puskesmas')->name('puskesmas.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\PuskesmasController::class, 'index'])->name('dashboard');

    // Data Kasus - Kasus Pneumonia pada Balita (Puskesmas Scoped)
    Route::get('/kasus-pneumonia', [\App\Http\Controllers\PuskesmasController::class, 'kasusPneumonia'])->name('kasus_pneumonia');
    Route::post('/kasus-pneumonia/tahun', [\App\Http\Controllers\PuskesmasController::class, 'storeTahunKasusPneumonia'])->name('kasus_pneumonia.store_tahun');
    Route::get('/kasus-pneumonia/{tahun}', [\App\Http\Controllers\PuskesmasController::class, 'bulanKasusPneumonia'])->name('kasus_pneumonia.bulan');
    Route::get('/kasus-pneumonia/{tahun}/rekapan', [\App\Http\Controllers\PuskesmasController::class, 'rekapanKasusPneumoniaTahun'])->name('kasus_pneumonia.rekapan');
    Route::get('/kasus-pneumonia/{tahun}/{bulan}/rekapan', [\App\Http\Controllers\PuskesmasController::class, 'rekapanKasusPneumoniaBulan'])->name('kasus_pneumonia.rekapan_bulan');
    Route::get('/kasus-pneumonia/{tahun}/{bulan}/edit', [\App\Http\Controllers\PuskesmasController::class, 'editKasusPneumoniaBulan'])->name('kasus_pneumonia.edit_bulan');
    Route::put('/kasus-pneumonia/{tahun}/{bulan}', [\App\Http\Controllers\PuskesmasController::class, 'updateKasusPneumoniaBulan'])->name('kasus_pneumonia.update_bulan');

    // Data Faktor Risiko (Puskesmas Scoped)
    Route::get('/faktor-risiko/{tipe}', [\App\Http\Controllers\PuskesmasController::class, 'faktorRisiko'])->name('faktor_risiko');
    Route::get('/faktor-risiko/{tipe}/{tahun}/rekapan', [\App\Http\Controllers\PuskesmasController::class, 'rekapanFaktorRisiko'])->name('faktor_risiko.rekapan');
    Route::get('/faktor-risiko/{tipe}/{tahun}/edit', [\App\Http\Controllers\PuskesmasController::class, 'editFaktorRisiko'])->name('faktor_risiko.edit');
    Route::put('/faktor-risiko/{tipe}/{tahun}', [\App\Http\Controllers\PuskesmasController::class, 'updateFaktorRisiko'])->name('faktor_risiko.update');
});
