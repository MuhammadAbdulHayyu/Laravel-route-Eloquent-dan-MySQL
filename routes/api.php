<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;


// Ambil semua user
Route::get('/users', function () {
    return User::all();
});

// Ambil user dengan umur > 25
Route::get('/users/above25', function () {
    return User::where('age', '>', 25)->get();
});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
