<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login' , [AuthController::class , 'loginShow'])->name('login');
Route::post('authenticate' , [AuthController::class,'authenticate'])->name('authenticate');
Route::get('registration' , [AuthController::class,'registration'])->name('registration');


Route::post('processRegister',[AuthController::class,'processRegister'])->name('processRegister');
Route::get('logout' , [AuthController::class , 'logout'])->name('logout');


Route::middleware('auth.custom')->group(function(){
       Route::get('dashboard' , [AuthController::class,'dashboard'])->name('User.dashboard');
       Route::get('admindashboard' , [AuthController::class,'admindashboard'])->middleware('auth.custom:admin')->name('Admin.dashboard');
});
