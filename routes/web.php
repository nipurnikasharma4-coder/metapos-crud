<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\BannerManagementController;
use App\Http\Controllers\Admin\MasterController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;

Route::get('/',[HomeController::class,'index']);


// admin routes start
Route::get('/admin', function () {
    return redirect('/login');
});

Auth::routes();

Route::prefix('admin')->group(function () {    
    Route::get('/home', [DashboardController::class, 'index'])->name('home'); 

    Route::get('/about',[AboutController::class,'index'])->name('about');
    Route::post('/add-about',[AboutController::class,'add'])->name('add-about');
    Route::get('/edit-about/{id}',[AboutController::class,'edit'])->name('edit-about');
    Route::post('update-about/{id}',[AboutController::class,'update'])->name('update-about');

    Route::get('/banner',[BannerManagementController::class,'index'])->name('banner');
    Route::post('/add-banner',[BannerManagementController::class,'add'])->name('add-banner');
    Route::get('/edit-banner/{id}',[BannerManagementController::class,'edit'])->name('edit-banner');
    Route::post('update-banner/{id}',[BannerManagementController::class,'update'])->name('update-banner');

    Route::get('/service',[ServiceController::class,'index'])->name('service');
    Route::post('/add-service',[ServiceController::class,'add'])->name('add-service');
    Route::get('/edit-service/{id}',[ServiceController::class,'edit'])->name('edit-service');
    Route::post('update-service/{id}',[ServiceController::class,'update'])->name('update-service');

    Route::get('/settings',[SettingController::class,'index'])->name('settings');
    Route::post('/add-setting',[SettingController::class,'add'])->name('add-setting');
    Route::get('/edit-setting/{id}',[SettingController::class,'edit'])->name('edit-setting');
    Route::post('update-setting/{id}',[SettingController::class,'update'])->name('update-setting');

    Route::get('/master',[MasterController::class,'index'])->name('master');
    Route::post('/add-master',[MasterController::class,'add'])->name('add-master');
    Route::get('/edit-master/{id}',[MasterController::class,'edit'])->name('edit-master');
    Route::post('update-master/{id}',[MasterController::class,'update'])->name('update-master');


});
