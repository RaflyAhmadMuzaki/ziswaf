<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local')) {
    Route::get('/dev/components', function () {
        return view('dev.components');
    })->name('dev.components');
}
