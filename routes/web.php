<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\TagController;

Route::get('/', function () {
    return view('welcome');
})->name('homepage');

Route::get('/chi-siamo', function () {
    return view('about-us');
})->name('aboutUs');

Route::get('/contatti', [PublicController::class, 'contacts'])->name('contacts');
Route::post('/contatti', [PublicController::class, 'sendMail'])->name('contacts.send');

Route::get('/movies', [MovieController::class, 'movieList'])->name('movie.list');
Route::get('/movies/create', [MovieController::class, 'create'])->name('movie.create')->middleware('auth');
Route::post('/movies', [MovieController::class, 'store'])->name('movie.store')->middleware('auth');
Route::get('/movies/{id}', [MovieController::class, 'movieDetail'])->name('movie.detail');
Route::get('/movies/{id}/edit', [MovieController::class, 'edit'])->name('movie.edit')->middleware('auth');
Route::put('/movies/{id}', [MovieController::class, 'update'])->name('movie.update')->middleware('auth');
Route::delete('/movies/{id}', [MovieController::class, 'destroy'])->name('movie.destroy')->middleware('auth');
Route::resource('articles', ArticleController::class)->except(['destroy']);

Route::get('/tags/create', [TagController::class, 'create'])->name('tags.create');
Route::post('/tags', [TagController::class, 'store'])->name('tags.store');