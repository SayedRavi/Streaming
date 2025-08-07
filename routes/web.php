<?php

use Illuminate\Support\Facades\Route;
//
//Route::get('/', function () {
//    return view('welcome');
//});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::redirect('/', '/home');
Route::group(['prefix' => 'show'], function (){
    Route::get('anime/show-details/{id}', [\App\Http\Controllers\Anime\AnimeController::class, 'animeDetails'])
        ->name('anime.show-details');
    Route::post('anime/insert-comment/{id}', [\App\Http\Controllers\Anime\AnimeController::class, 'insertComment'])
        ->name('anime.insert-comment');

    Route::post('anime/follow/{id}', [\App\Http\Controllers\Anime\AnimeController::class, 'follow'])
        ->name('anime.follow');

    Route::get('anime/anime-watching/{show_id}/{episode_id}', [\App\Http\Controllers\Anime\AnimeController::class, 'animeWatching'])
        ->name('anime.watching');

    Route::get('anime/category/{category_name}', [\App\Http\Controllers\Anime\AnimeController::class, 'category'])
        ->name('anime.category');

    Route::post('anime/search', [\App\Http\Controllers\Anime\AnimeController::class, 'searchShows'])
        ->name('anime.search');
});


Route::get('users/followed-shows', [\App\Http\Controllers\User\UsersController::class, 'followedShows'])
    ->name('users.followed-shows')->middleware('auth:web');

Route::get('admin/login',[\App\Http\Controllers\Admins\AdminController::class, 'viewLogin'])->name('admin.login')
->middleware(\App\Http\Middleware\CheckForAuth::class);
Route::post('admin/login',[\App\Http\Controllers\Admins\AdminController::class, 'checkLogin'])->name('check.login');

Route::group(['prefix' => 'admin', 'middleware' => 'auth:admin'], function (){
    Route::get('/index', [\App\Http\Controllers\Admins\AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/all-admins', [\App\Http\Controllers\Admins\AdminController::class, 'allAdmins'])->name('admin.all');
    Route::get('/create-admin', [\App\Http\Controllers\Admins\AdminController::class, 'createAdmin'])->name('admin.create');
    Route::post('/create-admin', [\App\Http\Controllers\Admins\AdminController::class, 'addAdmin'])->name('admin.add');
    Route::get('/all-shows', [\App\Http\Controllers\Admins\AdminController::class, 'allShows'])->name('admin.all.shows');
    Route::get('/create-show', [\App\Http\Controllers\Admins\AdminController::class, 'createShow'])->name('admin.create.show');
    Route::post('/create-show', [\App\Http\Controllers\Admins\AdminController::class, 'storeShow'])->name('admin.store.show');
    Route::delete('/delete-show/{id}', [\App\Http\Controllers\Admins\AdminController::class, 'deleteShow'])->name('admin.delete.show');
    Route::get('/all-genres', [\App\Http\Controllers\Admins\AdminController::class, 'allGenres'])->name('admin.all.genre');
    Route::get('/delete-genre/{id}', [\App\Http\Controllers\Admins\AdminController::class, 'deleteGenre'])->name('admin.delete.genre');
    Route::get('/create-genre', [\App\Http\Controllers\Admins\AdminController::class, 'createGenre'])->name('admin.create.cat');
    Route::post('/create-genre', [\App\Http\Controllers\Admins\AdminController::class, 'storeGenre'])->name('admin.store.cat');

    Route::get('/all-episodes', [\App\Http\Controllers\Admins\AdminController::class, 'allEpisodes'])->name('admin.all.episodes');
    Route::get('/create-episode', [\App\Http\Controllers\Admins\AdminController::class, 'createEpisode'])->name('admin.create.episode');
    Route::post('/store-episode', [\App\Http\Controllers\Admins\AdminController::class, 'storeEpisode'])->name('admin.store.episode');
    Route::get('/delete-episode/{id}', [\App\Http\Controllers\Admins\AdminController::class, 'deleteEpisode'])->name('admin.delete.episode');



});

