<?php

use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PreOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('kartu', CardController::class)->name('cards');
Route::get('peran/{slug}', RoleController::class)->name('role');
Route::get('coba-main', [ScoreController::class, 'play'])->name('play');
Route::post('skor', [ScoreController::class, 'store'])->middleware(['auth', 'throttle:10,1'])->name('scores.store');
Route::view('peringkat', 'leaderboard')->name('leaderboard');
Route::view('galeri', 'gallery')->name('gallery');
Route::post('register', RegisterController::class)->middleware(['guest', 'throttle:6,1'])->name('register');
Route::redirect('map', '/#peta')->name('map');
Route::view('pre-order', 'preorder')->name('preorder');
Route::post('pre-order', [PreOrderController::class, 'store'])->middleware('throttle:5,1');
Route::view('rules', 'rules')->name('rules');
Route::get('ar-viewer', [PageController::class, 'ar'])->name('ar');
Route::get('download', [PageController::class, 'download'])->name('download');

Route::view('login', 'login')->middleware('guest')->name('login');
Route::post('login', [PageController::class, 'login'])->middleware('throttle:6,1');
Route::post('logout', [PageController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('players', [DashboardController::class, 'players'])->name('players');
    Route::delete('scores/{score}', [DashboardController::class, 'destroyScore'])->name('scores.destroy');
    Route::post('playtest', [DashboardController::class, 'photo'])->name('photo');
    Route::put('pre-orders/{preOrder}', [DashboardController::class, 'orderStatus'])->name('preorders.update');
    Route::get('pre-orders', [PreOrderController::class, 'index'])->name('preorders');
    Route::delete('pre-orders/{preOrder}', [PreOrderController::class, 'destroy'])->name('preorders.destroy');
    foreach (['role-cards' => 'role_card', 'islands' => 'island', 'spice-cards' => 'spice_card', 'ship-cards' => 'ship_card', 'obstacles' => 'obstacle'] as $type => $param) {
        Route::get($type, [CrudController::class, 'index'])->name("$type.index");
        Route::get("$type/create", [CrudController::class, 'form'])->name("$type.create");
        Route::post($type, [CrudController::class, 'save'])->name("$type.store");
        Route::get("$type/{{$param}}/edit", [CrudController::class, 'form'])->name("$type.edit");
        Route::put("$type/{{$param}}", [CrudController::class, 'save'])->name("$type.update");
        Route::delete("$type/{{$param}}", [CrudController::class, 'destroy'])->name("$type.destroy");
    }
});
