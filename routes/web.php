<?php

use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuktiTransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\JenisBiayaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MonitoringRealisasiController;
use App\Http\Controllers\OrangtuaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanSekolahController;
use App\Http\Controllers\PosAnggaranController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\TransaksiKeuanganController;
use App\Http\Controllers\TunggakanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'bendahara' => redirect()->route('bendahara.dashboard'),
            'orangtua'  => redirect()->route('orangtua.dashboard'),
            default     => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

$ruteKeuanganSekolah = function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Data
    Route::resource('tahun-ajaran', TahunAjaranController::class)->except(['show']);
    Route::resource('kelas', KelasController::class)->except(['show']);
    Route::resource('jenis-biaya', JenisBiayaController::class)->except(['show']);
    Route::resource('siswa', SiswaController::class)->except(['show']);

    // Tagihan
    Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/generate', [TagihanController::class, 'createGenerate'])->name('tagihan.generate');
    Route::post('/tagihan/generate', [TagihanController::class, 'storeGenerate'])->name('tagihan.generate.store');
    Route::get('/tagihan/{tagihan}', [TagihanController::class, 'show'])->name('tagihan.show');
    Route::get('/tagihan/{tagihan}/cetak', [TagihanController::class, 'cetakPdf'])->name('tagihan.cetak');
    Route::delete('/tagihan/{tagihan}', [TagihanController::class, 'destroy'])->name('tagihan.destroy');

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/catat', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::get('/pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansiPdf'])->name('pembayaran.kwitansi');

    // Tunggakan & Pengingat WhatsApp
    Route::get('/tunggakan', [TunggakanController::class, 'index'])->name('tunggakan.index');
    Route::post('/tunggakan/{siswa}/kirim-wa', [TunggakanController::class, 'kirimPengingatWa'])->name('tunggakan.kirim-wa');

    // Anggaran & Keuangan
    Route::resource('pos-anggaran', PosAnggaranController::class)->except(['show']);
    Route::resource('anggaran', AnggaranController::class)->except(['show']);
    Route::resource('transaksi', TransaksiKeuanganController::class);

    // Bukti Transaksi
    Route::get('/bukti', [BuktiTransaksiController::class, 'index'])->name('bukti.index');
    Route::post('/transaksi/{transaksi}/bukti', [BuktiTransaksiController::class, 'store'])->name('bukti.store');
    Route::get('/bukti/{bukti}/download', [BuktiTransaksiController::class, 'download'])->name('bukti.download');
    Route::delete('/bukti/{bukti}', [BuktiTransaksiController::class, 'destroy'])->name('bukti.destroy');

    // Monitoring Realisasi
    Route::get('/monitoring', [MonitoringRealisasiController::class, 'index'])->name('monitoring.index');

    // Laporan & Insight
    Route::get('/laporan/arus-kas', [LaporanController::class, 'arusKas'])->name('laporan.arus-kas');
    Route::get('/laporan/arus-kas/pdf', [LaporanController::class, 'arusKasPdf'])->name('laporan.arus-kas.pdf');
    Route::get('/laporan/arus-kas/excel', [LaporanController::class, 'arusKasExcel'])->name('laporan.arus-kas.excel');

    Route::get('/laporan/periodik', [LaporanController::class, 'periodik'])->name('laporan.periodik');
    Route::get('/laporan/periodik/pdf', [LaporanController::class, 'periodikPdf'])->name('laporan.periodik.pdf');
    Route::get('/laporan/periodik/excel', [LaporanController::class, 'periodikExcel'])->name('laporan.periodik.excel');

    Route::get('/insight', [InsightController::class, 'index'])->name('insight.index');
};

// Group Admin (Punya akses penuh termasuk Manajemen Pengguna & Profil Sekolah)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () use ($ruteKeuanganSekolah) {
    $ruteKeuanganSekolah();

    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/pengaturan-sekolah', [PengaturanSekolahController::class, 'edit'])->name('sekolah.edit');
    Route::put('/pengaturan-sekolah', [PengaturanSekolahController::class, 'update'])->name('sekolah.update');
});

// Group Bendahara
Route::middleware(['auth', 'role:bendahara'])->prefix('bendahara')->name('bendahara.')->group($ruteKeuanganSekolah);

// Group Portal Orang Tua
Route::middleware(['auth', 'role:orangtua'])->prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/dashboard', [OrangtuaController::class, 'dashboard'])->name('dashboard');
    Route::get('/tagihan', [OrangtuaController::class, 'tagihan'])->name('tagihan.index');
    Route::post('/tagihan/{tagihan}/bayar', [OrangtuaController::class, 'bayarTransfer'])->name('tagihan.bayar');
    Route::get('/riwayat', [OrangtuaController::class, 'riwayat'])->name('riwayat.index');
    Route::get('/pembayaran/{pembayaran}/kwitansi', [OrangtuaController::class, 'kwitansi'])->name('pembayaran.kwitansi');
});