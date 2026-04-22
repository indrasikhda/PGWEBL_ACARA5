<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//GEOJSON API
Route::get('/points', [ApiController::class, 'geojsonPoints'])
    ->name('geojson.points');
Route::get('/polyline', [ApiController::class, 'geojsonPolyline'])
    ->name('geojson.polyline');
Route::get('/polygon', [ApiController::class, 'geojsonPolygon'])
    ->name('geojson.polygon');

