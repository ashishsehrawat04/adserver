<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::post('/manage_login',[Controller::class,'manage_login'])->name('login_route');

Route::middleware(['auth.custom'])->group(function () {
Route::get('/logout',[Controller::class,'logout'])->name('logout_route');
Route::get('/dashboard',[Controller::class,'dashboard'])->name('dashboard');
Route::post('/dashboard',[Controller::class,'dashboard'])->name('dashboard');
Route::get('/adprovider',[Controller::class,'adprovider'])->name('adprovider');
Route::post('/adprovider/form',[Controller::class,'adproviderform'])->name('adproviderform');
Route::post('/adprovider',[Controller::class,'adprovider']);
Route::get('/test',[Controller::class,'test']);
Route::post('/register_app',[Controller::class,'appregister'])->name('app-register');
Route::get('/pushnotification',[Controller::class,'pushnotification'])->name('pushnotification');
Route::get('/editapp/{id}',[Controller::class,'edit'])->name('editapp');
Route::post('/edit-app',[Controller::class,'edit_details'])->name('edit_app_details');
Route::get('/deleteapp/{id}',[Controller::class,'delete'])->name('deleteapp');
Route::post('/update-version',[Controller::class,'update_verison'])->name('update-version');
Route::get('/details/{id}',[Controller::class,'ad_details'])->name('details');
Route::post('/ad-detail-js',[Controller::class,'ad_details_js'])->name('ad_details_js');
Route::post('/admob_keys',[Controller::class,'admob_keys'])->name('admob_keys');
Route::post('/savedetails-js',[Controller::class,'save_details_js'])->name('saveaddetail_js');
Route::post('/savedetailsofadprovider-js',[Controller::class,'ad_provider_js'])->name('ad_provider_js');
Route::post('/send-notification',[Controller::class,'send_notification'])->name('send_notificationn');

Route::get('/addprovider',[UserController::class,'addprovider'])->name('addprovider');
Route::get('/appprovider_id',[UserController::class,'appprovider_id']);
Route::get('getadmobdata',[UserController::class,'getadmobdata'])->name('getadmobdata');
Route::get('getmeta_data',[UserController::class,'getmeta_data'])->name('getmeta_data');
Route::get('getunity_data',[UserController::class,'getunity_data'])->name('getunity_data');
Route::get('getinmobi_data',[UserController::class,'getinmobi_data'])->name('getinmobi_data');
Route::get('getgreedy_game_data',[UserController::class,'getgreedy_game_data'])->name('getgreedy_game_data');
Route::post('update_admob_Data',[UserController::class,'update_admob_Data'])->name('update_admob_Data');
Route::post('update_meta_Data',[UserController::class,'update_meta_Data'])->name('update_meta_Data');
Route::post('update_unity_Data',[UserController::class,'update_unity_Data'])->name('update_unity_Data');
Route::post('update_inmobi_Data',[UserController::class,'update_inmobi_Data'])->name('update_inmobi_Data');
Route::post('update_greedy_Data',[UserController::class,'update_greedy_Data'])->name('update_greedy_Data');
Route::post('savepercentage',[UserController::class,'savepercentage'])->name('savepercentage');
Route::post('submit_inhousedata',[UserController::class,'submit_inhousedata'])->name('submit_inhousedata');
Route::get('inhouse',[UserController::class,'inhouse'])->name('inhouse'); 
Route::get('add_history',[UserController::class,'add_history']);
Route::get('deletedata/{id}',[UserController::class,'deletedata']);   
Route::post('submit_editdata',[UserController::class,'submit_editdata'])->name('submit_editdata');

Route::get('edit_data/{id}',[UserController::class,'editdata']);

//splash about_us
Route::get('/splash',[UserController::class,'splashdata'])->name('splash'); 
Route::post('add_splash',[UserController::class,'add_splash']);
Route::get('edit_splash/{id}',[UserController::class,'edit_splash']);
Route::post('/edit_submit',[UserController::class,'edit_submit']);
Route::get('delete_splash/{id}',[UserController::class,'delete_splash']);
Route::get('addsplash',[UserController::class,'addsplash']);

// about_us section
Route::get('about_us',[UserController::class,'about_us_'])->name('about_us');
Route::get('edit_aboutus/{id}',[UserController::class,'edit_aboutus']);
Route::get('delete_aboutus/{id}',[UserController::class,'delete_aboutus']);
Route::post('/add_aboutdata',[UserController::class,'submit_about']);
Route::post('/edit_aboutsubmit',[UserController::class,'edit_aboutsubmit']);
 });
Route::get('apppversion_id',[UserController::class,'apppversion_id'])->name('apppversion_id');  
Route::get('/toggle_status/{id}', [UserController::class, 'toggleStatus'])->name('toggle_status');


//cross promotion

Route::get('cross_promotion',[UserController::class,'cross_promotion'])->name('add.app');
Route::get('cross_promotion_list',[UserController::class,'cross_promotion_list'])->name('cross_promotion_list');
Route::get('cross_promotion_edit/{id}',[UserController::class,'cross_promotion_edit'])->name('apps.edit');
Route::get('cross_promotion_delete/{id}',[UserController::class,'cross_promotion_delete'])->name('apps.delete');
Route::post('update_cross_permotion',[UserController::class,'update_cross_permotion']); 
Route::post('add_cross_promotion',[UserController::class,'add_cross_promotion']); 






