<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

Route::get('/', [PageController::class, 'landingpage'])->name('home');

Route::get('/peta', [PageController::class, 'peta'])
->middleware(['auth', 'verified'])
->name('peta');

Route::get('/tabel', [PageController::class, 'tabel'])->name('tabel');

//points
Route::post('/points', [App\Http\Controllers\PointsController::class, 'store'])->name('points.store');
//Delete point
Route::delete('/delete-points/{id}', [App\Http\Controllers\PointsController::class, 'destroy'])->name('points.delete');
//Edit point
Route::get('/edit-point/{id}', [App\Http\Controllers\PointsController::class, 'edit'])->name('point.edit');
//Update point
Route::patch('/update-point/{id}', [App\Http\Controllers\PointsController::class, 'update'])->name('point.update');
//polylines
Route::post('/polyline', [App\Http\Controllers\PolylinesController::class, 'store'])->name('polyline.store');
//Delete polyline
Route::delete('/delete-polyline/{id}', [App\Http\Controllers\PolylinesController::class, 'destroy'])->name('polyline.delete');
//Edit polyline
Route::get('/edit-polyline/{id}', [App\Http\Controllers\PolylinesController::class, 'edit'])->name('polyline.edit');
//Update polyline
Route::patch('/update-polyline/{id}', [App\Http\Controllers\PolylinesController::class, 'update'])->name('polyline.update');
//polygons
Route::post('/polygon', [App\Http\Controllers\PolygonsController::class, 'store'])->name('polygon.store');
//Delete polygon
Route::delete('/delete-polygon/{id}', [App\Http\Controllers\PolygonsController::class, 'destroy'])->name('polygon.delete');
//Edit polygon
Route::get('/edit-polygon/{id}', [App\Http\Controllers\PolygonsController::class, 'edit'])->name('polygon.edit');
//Update polygon
Route::patch('/update-polygon/{id}', [App\Http\Controllers\PolygonsController::class, 'update'])->name('polygon.update');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';

