<?php

use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/',[ ProgramController::class, 'index']);
