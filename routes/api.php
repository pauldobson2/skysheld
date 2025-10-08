<?php

use App\Http\Controllers\Api\ForgetPasswordController;
use App\Http\Controllers\Api\RegistrationController;
use Illuminate\Http\Request;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/user/register',[RegistrationController::class,'register']);
Route::post('/user/login',[RegistrationController::class,'login']);
Route::post('/forgetpassword/app/user', [ForgetPasswordController::class,'forgetPassword']);
Route::post('/checktoken/user', [ForgetPasswordController::class,'resetpasswordload']);
Route::post('/setpassword/user', [ForgetPasswordController::class,'resetpassword']);
