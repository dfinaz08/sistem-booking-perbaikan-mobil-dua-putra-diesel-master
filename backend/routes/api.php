<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BookingInspeksiController;
use App\Http\Controllers\Api\V1\JadwalPerbaikanController;
use App\Http\Controllers\Api\V1\JasaController;
use App\Http\Controllers\Api\V1\JenisInspeksiController;
use App\Http\Controllers\Api\V1\KendaraanController;
use App\Http\Controllers\Api\V1\MekanikController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\SparepartController;
use App\Http\Resources\Api\V1\PelangganResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->group(function () {
        Route::middleware('auth:sanctum')
            ->group(function () {
                Route::get('/user', function (Request $request) {
                    return response()->json(['data' => new PelangganResource($request->user())]);
                })->name('user');

                Route::post('/perbarui-profil', [AuthController::class, 'perbaruiProfil'])
                    ->name('perbarui-profil');

                Route::post('/logout', [AuthController::class, 'logout'])
                    ->name('logout');

                Route::get('/jasa', [JasaController::class, 'index'])
                    ->name('jasa.index');

                Route::get('/jasa/{jasa}', [JasaController::class, 'show'])
                    ->name('jasa.show');

                Route::get('/sparepart', [SparepartController::class, 'index'])
                    ->name('sparepart.index');

                Route::get('/sparepart/{sparepart}', [SparepartController::class, 'show'])
                    ->name('sparepart.show');

                Route::get('/mekanik', [MekanikController::class, 'index'])
                    ->name('mekanik.index');

                Route::get('/mekanik/{mekanik}', [MekanikController::class, 'show'])
                    ->name('mekanik.show');

                Route::get('/kendaraan', [KendaraanController::class, 'index'])
                    ->name('kendaraan.index');

                Route::post('/kendaraan', [KendaraanController::class, 'store'])
                    ->name('kendaraan.store');

                Route::get('/kendaraan/{kendaraan}', [KendaraanController::class, 'show'])
                    ->name('kendaraan.show');

                Route::get('/booking-inspeksi', [BookingInspeksiController::class, 'index'])
                    ->name('booking-inspeksi.index');

                Route::get('/kendaraan/{kendaraan}/booking-inspeksi', [BookingInspeksiController::class, 'bookingTerkaitKendaraan'])
                    ->name('kendaraan.booking-inspeksi.index');

                Route::post('/booking-inspeksi', [BookingInspeksiController::class, 'store'])
                    ->name('booking-inspeksi.store');

                Route::get('/booking-inspeksi/waktu-dibooking', [BookingInspeksiController::class, 'ambilWaktuDibooking'])
                    ->name('booking-inspeksi.waktu-dibooking');

                Route::get('/booking-inspeksi/{booking_inspeksi}', [BookingInspeksiController::class, 'show'])
                    ->name('booking-inspeksi.show');

                Route::post('/booking-inspeksi/{jadwal_perbaikan}/melanjutkan', [JadwalPerbaikanController::class, 'melanjutkan'])
                    ->name('booking-inspeksi.melanjutkan');

                Route::post('/booking-inspeksi/{jadwal_perbaikan}/tidak-melanjutkan', [JadwalPerbaikanController::class, 'tidakMelanjutkan'])
                    ->name('booking-inspeksi.tidak-melanjutkan');

                Route::post('/booking-inspeksi/{jadwal_perbaikan}/selesai-pembayaran', [JadwalPerbaikanController::class, 'selesaiPembayaran'])
                    ->name('booking-inspeksi.selesai-pembayaran');

                Route::post('/payment', [PaymentController::class, 'createTransaction']);

                Route::get('/jenis-inspeksi', [JenisInspeksiController::class, 'index'])
                    ->name('jenis-inspeksi.index');

                Route::get('/jenis-inspeksi/{jenis_inspeksi}', [JenisInspeksiController::class, 'show'])
                    ->name('jenis-inspeksi.show');
            });

        Route::post('/register', [AuthController::class, 'register'])
            ->name('register');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login');

        Route::post('/login/google', [AuthController::class, 'loginGoogle'])
            ->name('login.google');

        Route::post('/login/google/callback');
    });
