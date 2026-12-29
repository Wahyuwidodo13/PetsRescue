<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// Homepage
Route::get('/beranda', function () {
    return view('home.index');
})->name('home');

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Peta Laporan
Route::get('/peta-laporan', function () {
    return view('reports.map');
})->name('reports.map');

// Tentang Kami
Route::get('/tentang-kami', function () {
    return view('about.index');
})->name('about');
