<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\VideoController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/adserver', [Controller::class, 'callapi']);
Route::post('/adserver/tokens', [Controller::class,'storetoken']);
Route::get('/getsplash', [Controller::class,'getsplash_data']);
Route::get('/cms_token', [Controller::class,'cms_token']);
Route::post('/send-notification',[Controller::class,'send_notification'])->name('send_notificationn');

Route::get('/getsplashcon', [Controller::class,'gedata_con']);
Route::get('/get_cros_promotion', [Controller::class,'get_cros_promotion']);
Route::post('/add_splash', [Controller::class,'Add_splash']);



Route::get('/getabout', [Controller::class,'aboutdata']);
Route::post('/add_about', [Controller::class,'Add_about']);


Route::post('/fetch-video', [VideoController::class, 'fetchVideo']);

