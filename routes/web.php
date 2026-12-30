<?php

use App\Http\Controllers\PublicFormController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('about', function () {
    return view('public.about');
})->name('about');

Route::get('contact', function () {
    return view('public.contact');
})->name('contact');

Route::post('contact/send', [PublicFormController::class, 'sendContact'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

Route::get('stages', function () {
    return view('public.stages');
})->name('stages');

Route::post('stages', [PublicFormController::class, 'applyForInternship'])
    ->middleware('throttle:5,1')
    ->name('stages.apply');
