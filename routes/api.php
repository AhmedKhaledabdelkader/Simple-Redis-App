<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;






Route::prefix('movies')->group(base_path('routes/Apis/movie.php'));

Route::prefix('media')->group(base_path('routes/Apis/media.php'));