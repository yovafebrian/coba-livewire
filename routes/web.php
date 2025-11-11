<?php

use App\Livewire\Counter;
use App\Livewire\Users;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', function(){
    return view('users');
});
Route::get('/counter', function(){
    return view('counter');
});


// langsung ngambil dari component livewire
// Route::get('/counter',Counter::class);
// Route::get('/users',Users::class);
