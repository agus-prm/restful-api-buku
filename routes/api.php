<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;

Route::apiResource('buku', BukuController::class);