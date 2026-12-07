<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/monitoring', function () {
    return view('monitoring');
})->name('monitoring');

Route::get('/efisiensi', function () {
    return view('efisiensi');
})->name('efisiensi');