<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/user-form', 'user-form');

// CREATE
Route::post('/addUser', [UserController::class, 'addUser']);

// READ
Route::get('/user-data', [UserController::class, 'showUsers']);

// EDIT
Route::get('/edit-user/{id}', [UserController::class, 'edit']);

// UPDATE
Route::post('/update-user/{id}', [UserController::class, 'update']);

//DELETE
Route::get('/delete-user/{id}', [UserController::class, 'destroy']);
