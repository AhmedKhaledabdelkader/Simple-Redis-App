<?php

use App\Http\Controllers\Apis\MovieController;
use Illuminate\Support\Facades\Route;



Route::post('/add',[MovieController::class,'store'])->middleware(['validate.movie']);

Route::get('/',[MovieController::class,'index']);


