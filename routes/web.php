<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local')) {
    Route::get('/dev/komponen', function () {
        return view('dev.components');
    })->name('dev.komponen');
}
