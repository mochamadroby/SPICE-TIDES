<?php

use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('map', [PageController::class, 'map'])->name('map');
Route::view('rules', 'rules')->name('rules');
Route::get('ar-viewer', [PageController::class, 'ar'])->name('ar');
Route::get('ar-viewer/camera', [PageController::class, 'camera'])->name('ar.camera');

Route::view('login', 'login')->middleware('guest')->name('login');
Route::post('login', [PageController::class, 'login'])->middleware('throttle:6,1');
Route::post('logout', [PageController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('mind', [CrudController::class, 'mind'])->name('mind');

    foreach (['role-cards' => 'role_card', 'islands' => 'island', 'spice-cards' => 'spice_card', 'ship-cards' => 'ship_card'] as $type => $param) {
        Route::get($type, [CrudController::class, 'index'])->name("$type.index");
        Route::get("$type/create", [CrudController::class, 'form'])->name("$type.create");
        Route::post($type, [CrudController::class, 'save'])->name("$type.store");
        Route::get("$type/{{$param}}/edit", [CrudController::class, 'form'])->name("$type.edit");
        Route::put("$type/{{$param}}", [CrudController::class, 'save'])->name("$type.update");
        Route::delete("$type/{{$param}}", [CrudController::class, 'destroy'])->name("$type.destroy");
    }
});
