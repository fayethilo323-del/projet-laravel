<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
}); 
Route::get('/tables', function () {
    return view('tables');
});


Route::get('/registre', function () {
    return view('registre');
});
