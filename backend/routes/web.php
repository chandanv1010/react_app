<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\V1\HomeController;

Route::get('/', [HomeController::class, 'index']);

