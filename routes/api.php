<?php

use App\Http\Controllers\LendingApiController;
use Edwinrtoha\Laravelboilerplate\Router;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [\App\Http\Controllers\AuthApiController::class, 'login']);
    Route::get('logout', [\App\Http\Controllers\AuthApiController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('checktoken', [\App\Http\Controllers\AuthApiController::class, 'checktoken'])->middleware('auth:sanctum');
});


$router = new Router();

$router->generateGroup('lending', LendingApiController::class, ['*']);