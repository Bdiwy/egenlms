<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Teacher routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group. Enjoy building your Teacher!
|
*/


Route::get('/teacher', function () {
    return redirect('/teacher/signin');
});

Route::get('teacher/signin', 'Teacher\LoginController@index')->name('teacher.login.form');
Route::post('teacher/signin', 'Teacher\LoginController@login')->name('teacher.login');

Route::prefix('teacher')->namespace('Teacher')->name('teacher.')->middleware(['teacher:teacher', 'locale'])->group(function () {

    Route::get('home', 'HomeController@index')->name('home');
    Route::get('schedule', 'HomeController@schedule')->name('schedule');
    Route::get('studentslist','HomeController@studentslist')->name('studentslist');
    Route::get('salary','HomeController@salary')->name('salary');
    Route::get('library','HomeController@library')->name('library');
    Route::get('logout', 'LoginController@logout')->name('logout');


});
