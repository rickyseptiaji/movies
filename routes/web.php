
<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'AuthController@showLogin')->name('login');
Route::post('/login', 'AuthController@login');
Route::get('/logout', 'AuthController@logout')->name('logout');

Route::group(['middleware' => 'check.login'], function () {
    Route::get('/movies', 'MovieController@index')->name('movies');
    Route::get('/movies/search', 'MovieController@search');
    Route::get('/movies/{id}', 'MovieController@detail')->name('movies.detail');

    Route::post('/favorite', 'FavoriteController@store');
    Route::get('/favorites', 'FavoriteController@index')->name('favorites');
    Route::delete('/favorite/{id}', 'FavoriteController@destroy');
});
