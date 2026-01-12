<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');
});

// changed this to shorthand inertia route call
// Route::get('/about', function () {
//     return inertia('About', ['user' => 'Siena']);
// });

Route::inertia('/about', 'About', ['user' => 'Siena']);
