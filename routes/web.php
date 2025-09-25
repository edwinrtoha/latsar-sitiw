<?php

use App\Http\Controllers\LendingApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', fn () => redirect()->route('filament.admin.auth.login'))
    ->name('login');

Route::get('/lending/print/{id}', [LendingApiController::class, 'print'])->name('lending.print')->middleware('auth:sanctum');