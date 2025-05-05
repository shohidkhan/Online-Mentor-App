<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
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


Route::post('/user/register', [RegisterController::class, 'userRegister'])->name('user.register');
Route::post('/user/login', [LoginController::class,'login'])->name('user.login');
Route::post('/otp/verify', [RegisterController::class,'otpVarify'])->name('user.verify');
Route::post('/user/otp/resend', [RegisterController::class,'otpResend'])->name('user.otp.resend');

//otp send route for reset password
Route::post("/verify/otp/send", [LoginController::class,'emailVarify'])->name('user.otp.send');
Route::post('/otp/verify/reset', [LoginController::class,'otpVarify'])->name('user.otp.verify');
Route::post('/otp/resend', [LoginController::class,'otpResend'])->name('user.otp.resend.password');

Route::middleware('auth:api')->group(function () {
    // Route::get('/user/verify', 'verifyUser')->name('user.verify');
    // Route::post('/user/verify', 'verifyUser')->name('user.verify.post');
    Route::put('/user/profile/update',[UserController::class,'userUpdate'])->name('user.update');
    Route::get('/user/data',[UserController::class,'userData'])->name('user.data');
    Route::post('/user/logout', [UserController::class,'logout'])->name('user.logout');
    Route::post('password/reset', [LoginController::class,'resetPassword'])->name('user.password.reset');
});



