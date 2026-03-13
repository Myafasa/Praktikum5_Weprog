<?php

use App\Http\Controllers\AnimeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('anime.index');
});

Route::resource('anime', AnimeController::class);