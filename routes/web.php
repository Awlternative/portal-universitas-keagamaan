<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/kajian', [PublicController::class, 'eventsIndex'])->name('events.index');
Route::get('/kajian/{slug}', [PublicController::class, 'eventsShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('events.show');

Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('news.show');

Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementsShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('announcements.show');

Route::get('/program-studi', [PublicController::class, 'programsIndex'])->name('programs.index');
Route::get('/program-studi/{slug}', [PublicController::class, 'programsShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('programs.show');

Route::get('/fasilitas', [PublicController::class, 'facilitiesIndex'])->name('facilities.index');
Route::get('/fasilitas/{slug}', [PublicController::class, 'facilitiesShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('facilities.show');
