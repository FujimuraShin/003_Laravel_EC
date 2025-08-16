<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ECInitController;
use App\Http\Controllers\ECDetailController;

/*
Route::get('/', function () {
    return view('welcome');
});
*/

/*
Route::get('/',function(){
    return view('ECInit');
});
*/


Route::get('/',[ECInitController::class,'index'])->name('ECInit');

Route::get('/detail',[ECDetailController::class,'index'])->name('ECDetail');
