<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/', 'welcome')->name('home');
Route::view('/club', 'public.pages.club')->name('club');
Route::view('/activites', 'public.pages.activities')->name('activities');
Route::view('/coachs', 'public.pages.coaches')->name('coaches');
Route::view('/formation-continue', 'public.pages.formation')->name('formation');
Route::view('/actualites-medias', 'public.pages.news')->name('news');
Route::view('/inscriptions', 'public.pages.registration')->name('registration');
Route::view('/contact', 'public.pages.contact')->name('contact');