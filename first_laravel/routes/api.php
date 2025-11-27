<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// generic route
Route::get("/users", function () {
    return "Hello World";
});

Route::post("/", [UserController::class, 'createUser']);
Route::get("/get", [UserController::class, 'getUsers']);
Route::get("/get/{id}", [UserController::class, 'getUserById']);
Route::put('/update/{id}', [UserController::class, 'updateUser']);
Route::delete('/delete/{id}', [UserController::class, 'deleteUser']);
