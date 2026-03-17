<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArtisanController;

Route::get('/user/all', [UserController::class,"all"]);
Route::get('/test', [PostController::class,"test"]);
Route::get('/show', [UserController::class,"show"]);
Route::get('/zadan', [ArtisanController::class,"zadan"]);







