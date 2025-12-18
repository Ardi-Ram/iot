<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuhuController;
use App\Http\Controllers\CahayaController;
use App\Http\Controllers\TinggiAirController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\TerminalController;
use App\Http\Controllers\WaterTankController;

/*
|--------------------------------------------------------------------------
| AUTH (Guest Only)
|--------------------------------------------------------------------------
*/

Route::get('/cek-session', function () {
    dd(session()->all());
});
Route::get('/cek-api', function () {
    $token = session('iot_token');

    $res = Http::withToken($token)
        ->get(config('services.iot.url') . '/api/user');

    dd([
        'api_url' => config('services.iot.url'),
        'status' => $res->status(),
        'response' => $res->json(),
    ]);
});

Route::get('/debug-token', function () {
    return session('iot_token');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


Route::get('/devices', [DeviceController::class, 'index'])->name('device.index');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Harus Login)
|--------------------------------------------------------------------------
*/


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
    | CAHAYA
    |--------------------------------------------------------------------------
    */
Route::get('/cahaya', [CahayaController::class, 'index'])->name('cahaya.index');
Route::get('/cahaya/data', [CahayaController::class, 'data'])->name('cahaya.data');

Route::post('/cahaya/set-mode', [CahayaController::class, 'setMode'])->name('cahaya.setMode');
Route::post('/cahaya/manual', [CahayaController::class, 'manual'])->name('cahaya.manual');
Route::post('/cahaya/update-config', [CahayaController::class, 'updateConfig'])->name('cahaya.updateConfig');


/*
    |--------------------------------------------------------------------------
    | PERANGKAT
    |--------------------------------------------------------------------------
 
*/
Route::get('/terminal/{code}', [TerminalController::class, 'index'])
    ->name('terminal.index');

Route::get('/terminal/{code}/status', [TerminalController::class, 'status'])
    ->name('terminal.status');

Route::post('/terminal/{code}/control', [TerminalController::class, 'control'])
    ->name('terminal.control');
/*
    |--------------------------------------------------------------------------
    | Tinggi Air
    |--------------------------------------------------------------------------
    */


Route::get('/tinggi-air', [WaterTankController::class, 'index'])
    ->name('tinggi-air.index');

Route::get('/tinggi-air/data', [WaterTankController::class, 'data'])
    ->name('tinggi-air.data');

Route::post('/tinggi-air/mode', [WaterTankController::class, 'setMode'])
    ->name('tinggi-air.mode');

Route::post('/tinggi-air/config', [WaterTankController::class, 'updateConfig'])
    ->name('tinggi-air.config');
