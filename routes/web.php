<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('about', function (){
    return view('public.about');
})->name('about');

Route::get('contact', function (){
    return view('public.contact');
})->name('contact');