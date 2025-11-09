<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MakananController;

Route::get('/', function () {
    return redirect('/makanans');
});

Route::resource('makanans', MakananController::class);
