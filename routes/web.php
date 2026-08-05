<?php

use App\Http\Controllers\FormController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/register', [FormController::class, "registerForm"]);
Route::post("/submit", [FormController::class, "register"]);
Route::get('/login',[FormController::class, "loginForm"]);


