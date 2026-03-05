<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/even', function () {
    return view('even');
});

Route::get('/prime', function () {
    return view('prime');
});

Route::get('/multable/{number?}', function ($number = null) {
    $j = $number ?? 5;
    return view('multable', compact('j'));
});
