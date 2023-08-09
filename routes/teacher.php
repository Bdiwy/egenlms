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

    // Route::get('homePage','HomeController@homePage')->name('homePage');
    // Route::get('weekly', 'HomeController@weekly')->name('weekly');
    // Route::get('listStudent','HomeController@listStudent')->name('listStudent');
    // Route::get('course','HomeController@course')->name('course');
    // Route::get('salaryDetails','HomeController@salaryDetails')->name('salaryDetails');
    // Route::get('classDetails','HomeController@classDetails')->name('classDetails');
    
    
    
    Route::get('timetable', 'HomeController@timetable')->name('timetable');
    Route::get('studentslist', 'HomeController@studentslist')->name('studentslist');
    Route::get('salary', 'HomeController@salary')->name('salary');
    Route::get('library', 'HomeController@library')->name('library');
    Route::get('class-report', 'HomeController@report')->name('report');
    Route::get('student-history/{id}', 'HomeController@history')->name('history');
    
    Route::get('logout', 'LoginController@logout')->name('logout');




});
