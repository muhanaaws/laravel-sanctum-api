<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ApiSanctumController;

Route::post('/login', [ApiSanctumController::class, 'login']);
Route::middleware('auth:sanctum')->get('/user', [ApiSanctumController::class, 'user']);
