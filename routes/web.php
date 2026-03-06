<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('admin')->group(function(){

    Route::get('/login',[AuthController::class,'loginForm'])->name('admin.login');
    Route::post('/login',[AuthController::class,'login']);

    Route::get('/dashboard',[AuthController::class,'dashboard'])->middleware('auth:admin');

    Route::get('/logout',[AuthController::class,'logout']);

});
