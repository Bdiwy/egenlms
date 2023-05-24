<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Student routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group. Enjoy building your Student!
|
*/

Route::get('/student', function () {
    return redirect('/student/signin');
});

Route::get('student/signin', 'Student\LoginController@index')->name('student.login.form');
Route::post('student/signin', 'Student\LoginController@login')->name('student.login');

Route::prefix('student')->namespace('Student')->name('student.')->group(function () {

    Route::get('home', 'HomeController@index')->name('home');
    Route::get('homePage','HomeController@homePage')->name('homePage');
    Route::get('students','HomeController@students')->name('students');
    Route::get('history_course','HomeController@history_course')->name('history_course');
    Route::get('history_details','HomeController@history_details')->name('history_details');
    Route::get('reports','HomeController@reports')->name('reports');
    Route::get('student_schedule','HomeController@student_schedule')->name('student_schedule');
    Route::get('course_material','HomeController@course_material')->name('course_material');
    Route::get('course_material_lesson','HomeController@course_material_lesson')->name('course_material_lesson');
    Route::get('lesson_page','HomeController@lesson_page')->name('lesson_page');
    Route::get('complaint','HomeController@complaint')->name('complaint');
    Route::get('new_complaint','HomeController@new_complaint')->name('new_complaint');
    Route::get('new_complaint_other','HomeController@new_complaint_other')->name('new_complaint_other');
    Route::get('complaint_pending','HomeController@complaint_pending')->name('complaint_pending');
    Route::get('ind_details','HomeController@ind_details')->name('ind_details');
    Route::get('refer_friend','HomeController@refer_friend')->name('refer_friend');
    Route::post('logout', 'LoginController@logout')->name('logout');

});
