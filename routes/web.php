<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\ReligiousEventController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik Portal UMN
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Autentikasi Admin / Editor
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Admin & Editor (RBAC)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('kajian', ReligiousEventController::class)
            ->except(['show'])
            ->parameters(['kajian' => 'event'])
            ->names('events');

        Route::resource('berita', NewsController::class)
            ->except(['show'])
            ->parameters(['berita' => 'news'])
            ->names('news');

        Route::patch('pengumuman/{announcement}/toggle', [AnnouncementController::class, 'toggle'])
            ->name('announcements.toggle');

        Route::resource('pengumuman', AnnouncementController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements');

        // Modul khusus Admin (Editor wajib ditolak HTTP 403)
        Route::middleware('role:admin')->group(function (): void {
            Route::resource('program-studi', StudyProgramController::class)
                ->except(['show'])
                ->parameters(['program-studi' => 'program'])
                ->names('programs');

            Route::resource('fasilitas', FacilityController::class)
                ->except(['show'])
                ->parameters(['fasilitas' => 'facility'])
                ->names('facilities');

            Route::resource('users', UserController::class)
                ->except(['show'])
                ->names('users');
        });
    });
