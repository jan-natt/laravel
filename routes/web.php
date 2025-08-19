<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pagecontroller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/mymiddleware/{age}', function ($age) {
    return view('testview');
});->middleware('age');

Route::ger('/no-access',function(){
	return " not allowed";
})
