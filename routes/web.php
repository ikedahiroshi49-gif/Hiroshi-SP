<?php

use App\Http\Controllers\GamegachaController;
use App\Http\Controllers\Offical_Gacha_RateController;
use App\Http\Controllers\SocialgameController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});
Route::middleware('auth')->group(function () {
    Route::resource('socialgames', SocialgameController::class);
    Route::get('gamegachas/{gamegacha}/add', [GamegachaController::class, 'addForm'])
        ->name('gamegachas.addForm');
    Route::patch('gamegachas/{gamegacha}/add', [GamegachaController::class, 'add'])
        ->name('gamegachas.add');
    Route::resource('gamegachas', GamegachaController::class);
    Route::resource('gamegachas.offical_gacha_rates', Offical_Gacha_RateController::class)
        ->shallow()
        ->parameters(['offical_gacha_rates' => 'offical_gacha_rate']);
});
