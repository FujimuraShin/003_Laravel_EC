<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ECInitController;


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

Route::get('/{id}',[ECInitController::class,'show'])->name('show');
