<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController; // <-- Add this line

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Our public route for registering a new user
Route::post('/register', [AuthController::class, 'register']); // <-- And add this line

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

