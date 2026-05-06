<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/peta', [PageController::class, 'peta'])->name('peta');

Route::get('/tabel', [PageController::class, 'tabel'])->name('tabel');

//points
Route::post('/points', [App\Http\Controllers\PointsController::class, 'store'])->name('points.store');
//Delete point
Route::delete('/delete-points/{id}', [App\Http\Controllers\PointsController::class, 'destroy'])->name('points.delete');

//polylines
Route::post('/polyline', [App\Http\Controllers\PolylinesController::class, 'store'])->name('polyline.store');
//Delete polyline
Route::delete('/delete-polyline/{id}', [App\Http\Controllers\PolylinesController::class, 'destroy'])->name('polyline.delete');
//polygons
Route::post('/polygon', [App\Http\Controllers\PolygonsController::class, 'store'])->name('polygon.store');
//Delete polygon
Route::delete('/delete-polygon/{id}', [App\Http\Controllers\PolygonsController::class, 'destroy'])->name('polygon.delete');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
