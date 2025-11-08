<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('test', function () {
    // return view('test');
    return view('test');
});

Route::get('/send_get', function () {
    return view('send_get');
});
Route::get('/test_nav', function () {
    return view('test_nav');
});