<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::post('/leads/create', [\App\Http\Controllers\LeadsController::class, 'create']);
