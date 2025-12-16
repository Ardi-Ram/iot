<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuhuController;
use App\Http\Controllers\CahayaController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\TinggiAirController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| AUTH (Guest Only)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        return view('Dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | SUHU
    |--------------------------------------------------------------------------
    */
    Route::get('/suhu', [SuhuController::class, 'index'])->name('suhu.index');
    Route::get('/api/suhu/data', [SuhuController::class, 'data'])->name('suhu.data');

    /*
    |--------------------------------------------------------------------------
    | TINGGI AIR
    |--------------------------------------------------------------------------
    */

    Route::get('/tinggi-air', [TinggiAirController::class, 'index'])->name('tinggi-air.index');

    // API Routes untuk data real-time
    Route::get('/api/tinggi-air/data', [TinggiAirController::class, 'data'])->name('suhu.data'); // Menggunakan nama route yang sama dengan yang ada di view
    Route::post('/api/tinggi-air/pompa', [TinggiAirController::class, 'updatePompa'])->name('tinggi-air.pompa');
    Route::post('/api/tinggi-air/auto-mode', [TinggiAirController::class, 'toggleAutoMode'])->name('tinggi-air.auto-mode');
    Route::get('/api/tinggi-air/logs', [TinggiAirController::class, 'getPumpLogs'])->name('tinggi-air.logs');

    /*
    |--------------------------------------------------------------------------
    | CAHAYA
    |--------------------------------------------------------------------------
    */
    Route::get('/cahaya', [CahayaController::class, 'index'])->name('cahaya.index');
    Route::get('/cahaya/data', [CahayaController::class, 'data'])->name('cahaya.data');
    Route::post('/lampu/update', [CahayaController::class, 'updateLampu'])->name('lampu.update');

    /*
    |--------------------------------------------------------------------------
    | PERANGKAT
    |--------------------------------------------------------------------------
    */
    Route::get('/perangkat', [PerangkatController::class, 'create'])->name('perangkat.create');
    Route::post('/perangkat', [PerangkatController::class, 'store'])->name('perangkat.store');

    Route::get('/perangkat/list', [PerangkatController::class, 'list'])->name('perangkat.list');
    Route::post('/perangkat/toggle', [PerangkatController::class, 'toggle'])->name('perangkat.toggle');

    /*
    |--------------------------------------------------------------------------
    | SENSOR TEST
    |--------------------------------------------------------------------------
    */
    Route::get('/sensor', function () {
        return response()->json([
            'tinggi_air' => 120,
            'lampu' => 'ON',
            'suhu' => 29,
            'riwayat' => [28, 29, 30, 31, 29, 28],
        ]);
    });
});
