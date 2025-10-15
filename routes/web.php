<?php

use App\Http\Controllers\LendingApiController;
use App\Livewire\PublicDocumentCheck;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('filament.admin.pages.dashboard');
});

Route::get('/health', [\App\Http\Controllers\HealthCheckController::class, 'index'])->name('health');

Route::get('/login', fn () => redirect()->route('filament.admin.auth.login'))
    ->name('login');

Route::get('/lending/print/{id}', [LendingApiController::class, 'print'])->name('lending.print')->middleware('auth:sanctum');

Route::get('/document-check/{id}', PublicDocumentCheck::class)->name('public.posts');