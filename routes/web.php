<?php

use App\Http\Controllers\LendingApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/lending/print/{id}', [LendingApiController::class, 'print'])->name('lending.print'); //->middleware('auth:sanctum');