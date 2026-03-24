<?php

use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home',Function(){

return view('jobx');
});
Route::resource('hom',JobController::class);
Route::controller(JobController::class)->group(function(){
    
    Route::get('/ho');
});