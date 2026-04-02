<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArtisanController;
use App\Http\Controllers\LabaController;
use App\Http\Controllers\inputController;
use App\Http\Controllers\HttpController;
use App\Http\Controllers\DateController;
use App\Http\Controllers\NameController;
use App\Http\Controllers\CoolController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\YearController;
use App\Http\Controllers\TextController;
use App\Http\Controllers\AggeController;
Route::get('/user/all', [UserController::class,"all"]);
Route::get('/test', [PostController::class,"test"]);
Route::get('/show', [UserController::class,"show"]);
Route::get('/zadan', [ArtisanController::class,"zadan"]);
Route::get('/zadani', [LabaController::class,"play"]);
Route::get('/zadanie', [LabaController::class,"css"]);
Route::get('/input', [inputController::class,"input1"]);
Route::get('/', [HttpController::class,"text"]);
Route::get('/', [HttpController::class,"http"]);
Route::get('/date', [DateController::class,"dat"]);
Route::get('/nn', [NameController::class,"nn"]);
Route::get('/col', [CoolController::class,"col"]);
Route::get('/city', [CityController::class,"city"]);
Route::get('/ar', [YearController::class,"ar"]);
Route::get('/tt', [TextController::class,"tt"]);
Route::get('/agge', [AggeController::class,"agge"]);





