<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\User\UserController;


Route::group(['prefix' => 'v1'], function(){

    Route::group(['prefix' => 'auth'], function(){
        Route::post('authenticate', [LoginController::class, 'login']);
        Route::post('refresh', [LoginController::class, 'refresh']);

        Route::middleware(['jwt'])->group(function(){
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [LoginController::class, 'logout']);
        });
    });

    Route::middleware(['jwt'])->group(function(){
        Route::resource('users', UserController::class)->except(['create', 'edit']);
    });



});
