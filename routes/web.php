<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about', [RegisterController::class, 'create']);


Route::post('/about', [RegisterController::class, 'store']);

