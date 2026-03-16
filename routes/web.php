<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperheroController;

Route::get('/', function () {
    return redirect('/superheroes');
});

Route::resource('superheroes', SuperheroController::class);