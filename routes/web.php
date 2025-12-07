<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Main Page";
});


Route::get('/hello', function () {
    return "hello";
})->name('hello');

Route::get('/hallo', function () {
    return redirect()->route('hello');
});

Route::get('/greet/{name}', function ($name) {
    return 'hello '.$name;
});
