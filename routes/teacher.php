<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartMeetingController;
use App\Http\Controllers\Teacher\HomeController;
use App\Http\Controllers\Teacher\ChatController;
use App\Http\Controllers\Teacher\RegisterController;
use App\Http\Controllers\Teacher\SalaryClassReportController;
use App\Http\Controllers\Management\MemberCourseDetailsController;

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

Route::get('teacher/privacy', [HomeController::class, 'privacyPolicy'])->name('teacher.privacy');
Route::post('teacher/send-session-reminder', [MemberCourseDetailsController::class, 'send_session_reminder']);

// Route::get('teacher/signin', 'Teacher\LoginController@index')->name('teacher.login.form');
// Route::post('teacher/signin', 'Teacher\LoginController@login')->name('teacher.login');
// Route::get('teacher/register', 'Teacher\RegisterController@registerForm');

Route::prefix('teacher')->namespace('Teacher')->group(
    function () {
        Route::get('signin', 'LoginController@index')->name('teacher.login.form');
        Route::post('signin', 'LoginController@login')->name('teacher.login');
        Route::get('forgot-password', 'LoginController@forgotPasswordForm')->name('teacher.forgotPasswordForm');
        Route::post('forgot-password', 'LoginController@forgotPassword')->name('teacher.forgotPassword');
        Route::get('update-password', 'LoginController@updatePasswordForm')->name('teacher.updatePasswordForm');
        Route::post('update-password', 'LoginController@updatePassword')->name('teacher.updatePassword');
        Route::get('register', 'RegisterController@registerForm')->name('register.formTeacher');
        Route::post('register', 'RegisterController@registerTeacher')->name('registerTeacher');

    }
);
Route::get('resend', [RegisterController::class, 'resendCodeTeacher'])->name('resend');
Route::post('/teacher/get-country-data', [RegisterController::class, 'getCityTimezone']);
Route::post('/teacher/get-timezone', [RegisterController::class, 'getTimeDifference']);

Route::prefix('teacher')->namespace('Teacher')->name('teacher.')->middleware(['teacher:teacher'])->group(function () {

    Route::get('verification', 'RegisterController@verificationForm')->name('verify');
    Route::get('resend', 'RegisterController@resendCode')->name('resend');
    Route::post('verification', 'RegisterController@verifyPhoneNumber')->name('verify.form');
    Route::get('change-phone', 'RegisterController@changePhoneNumber')->name('verify.change');

    Route::middleware(['phoneVerified:teacher'])->group(function () {
        Route::get('home', 'HomeController@index')->name('home');
        Route::delete('deleteTeacher/{id}', 'HomeController@deleteStudent')->name('delet_adverts');
        Route::get('timetable', 'HomeController@timetable')->name('timetable');
        Route::get('studentslist', 'HomeController@studentslist')->name('studentslist');
        Route::post('/feedback', 'FeedbackController@store')->name('feedback');
        Route::get('salary', 'HomeController@salary')->name('salary');
        Route::get('library', 'HomeController@library')->name('library');
        Route::get('class-report', 'HomeController@report')->name('report');
        Route::get('teacher-history/{id}', 'HomeController@history')->name('history');
        Route::get('course-history/{id}', 'HomeController@history_lesson')->name('history.lesson');
        Route::get('salary-history/{id}', 'HomeController@salary_details')->name('salary.details');
        Route::get('update-result', 'SalaryClassReportController@filterResult')->name('update.result');
        Route::get('salary-class-report', 'SalaryClassReportController@index')->name('salary_class_report');
        Route::post('cancel-request-form', 'HomeController@Cancel_request');
        Route::post('enter-class', 'HomeController@change_class_status');
        Route::post('classes-end', 'HomeController@classes_end')->name('classes.end');
        Route::post('classes-absent', 'HomeController@classes_absent')->name('classes.absent');
        Route::post('get-schedual', 'HomeController@get_schedual');
        Route::post('shortcuts', 'HomeController@shortcuts')->name('shortcuts');
        Route::POST('shcedule/edit-avaialbility', 'HomeController@updateTeacherAvailability')->name('schedule.update_availability');

        Route::get('session-class-room/{id}/{userType}', [StartMeetingController::class, 'runMeeting'])->name('session.classRoom');


        Route::get('enroll-session-request/{id}', 'HomeController@enroll_session_request')->name('enroll_session_request');
        Route::post('enroll-session-request-store', 'HomeController@enroll_session_request_store')->name('enroll_session_request.store');

        # Profile
        Route::get('profile', 'ProfileController@index')->name('profile.index');
        Route::get('profile-edit', 'ProfileController@edit')->name('profile.edit');
        Route::post('profile-edit', 'ProfileController@update')->name('profile.update');

        Route::post('logout', 'LoginController@logout')->name('logout');
    });
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::get('loadGroupMessages/{chatId}', [ChatController::class, 'loadGroupMessages']);
    Route::post('sendMessage', [ChatController::class, 'sendMessage'])->name('sendMessage');
    Route::DELETE('deleteMessage', [ChatController::class, 'deleteMessage'])->name('deleteMessage');
});
Route::post('/teacher/message-seen ', [ChatController::class, 'messageseen']);
