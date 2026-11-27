<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.home');
})->name('home');


Route::get('/skill', function () {
    return view('frontend.skill');
})->name('skill');


Route::get('/project', function () {
    return view('frontend.project');
})->name('project');


Route::get('/cv' , function(){
    return view('frontend.cv');
})->name('cv');

Route::get('/contact' ,function(){
    return view('frontend.contact');
})->name('contact');