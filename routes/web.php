<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get ('/login.html', function (){
    return view('login');
});

Route::get('/register.html', function () {
    return view('register');
});
Route::get('/index.html', function () {
    return view('index');
});
Route::get('/tables.html', function () {
    return view('tables');
});