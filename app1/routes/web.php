<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homeController;
use App\Http\Controllers\dataController;

Route::get('/', function () {
    return view('welcome');
})-> name('homepage');



// Route::get('/about', function () {
//     return view('about');
// })-> name('aboutpage');

Route::get("/about",[homeController::class,'check'])->name('aboutpage');


Route::get('/contact', function () {
    return view('contact');
})-> name('contactpage');

Route::fallback( function () {
    return view('404');
});

Route::get('/Admin',[homeController::class,'addition'])->name('sum');
Route::get('/Admin',[homeController::class,'check2'])->name('check2');

Route::get('/data',[dataController::class,'data'])->name('data');

Route::post('/Submit',[dataController::class,'getdata'])->name('Submit');
Route::get('/fetch',[dataController::class,'fetch'])->name('fetch');

Route::get('/delete{id}',[dataController::class,'delete']);
Route::get('/edit{id}',[dataController::class,'edit']);

Route::post('/update{id}',[dataController::class,'update']);
Route::get('/search',[dataController::class,'search'])->name('search');