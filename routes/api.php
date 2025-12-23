<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::controller(\App\Http\Controllers\API\AuthController::class)->group(function () {
    Route::post('/login', 'login')->name('login');
    // Registration route disabled
    // Route::post('/register', 'register')->name('register');
});
Route::middleware('auth:sanctum')->group(function() {
    Route::get('/users', [\App\Http\Controllers\API\AuthController::class,'index'])->name('index');
    Route::get('/users/{id}', [\App\Http\Controllers\API\AuthController::class,'userwithid'])->name('index');

});
