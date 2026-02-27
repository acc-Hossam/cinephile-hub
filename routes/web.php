<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\MovieController;


Route::get('/', function () {
    return redirect()-> route('movies.index');
});
Route::resource("movies",MovieController::class)->only(['index','show']);