<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\haryad;
Route::get("/test",[haryad::class,"age"]);
Route::get("/Posts", [PostController::class,'index']);
Route::get('/', function () {
    return view('welcome');
});
