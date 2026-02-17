<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $name = "John";

    return view('home', ["name" => $name]);
});

Route::get('/about', function () {

    return view('/about');
});

Route::get('/contacts', function () {

    return view('/contacts');
});
