<?php

use Illuminate\Support\Facades\Route;

// Root - redirect ke home
Route::get('/', function () {
    return redirect()->route('home');
});

// Home
Route::get('/home', 'HomeController@index')->name('home');

// About
Route::get('/about', function () {
    return view('about');
});

// Experience
Route::get('/experience', function () {
    return view('experience');
});

// Portfolio
Route::get('/portfolio', function () {
    return view('portofolio');
});

// Contact
Route::get('/contact', function () {
    return view('contact');
});

// Upload foto profil
Route::post('/upload-profile-photo', 'ProfileController@uploadPhoto')->name('profile.upload');