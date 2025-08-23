<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ECInitController;
use App\Http\Controllers\CartController;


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

Route::get('/show/{id}',[ECInitController::class,'show'])->name('show');

Route::get('/cart/{id}',[CartController::class,'index'])->name('cart');
