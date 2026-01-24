<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/signup', [UserController::class, 'signupForm']);

Route::post('/submit-form', [UserController::class, 'submitForm']);

Route::get('/users', [UserController::class, 'list']);

Route::get('/delete/{id}', [UserController::class, 'delete']);

Route::get('/edit/{id}', [UserController::class, 'edit']);

Route::post('/update/{id}', [UserController::class, 'update']);