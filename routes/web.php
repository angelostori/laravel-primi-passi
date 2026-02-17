<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $name = "John";

    return view('home', ["name" => $name]);
});
