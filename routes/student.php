<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartMeetingController;
use App\Http\Controllers\Student\HomeController;
use App\Http\Controllers\Student\ChatController;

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

Route::get('student/privacy', [HomeController::class, 'privacyPolicy'])->name('student.privacy');


Route::prefix('student')->namespace('Student')->name('student.')->group(
    function () {
        Route::get('signin', 'LoginController@index')->name('login.form');
        Route::post('signin', 'LoginController@login')->name('login');
        Route::get('forgot-password', 'LoginController@forgotPasswordForm')->name('forgotPasswordForm');
        Route::post('forgot-password', 'LoginController@forgotPassword')->name('forgotPassword');
        Route::get('update-password', 'LoginController@updatePasswordForm')->name('updatePasswordForm');
        Route::post('update-password', 'LoginController@updatePassword')->name('updatePassword');
        Route::get('register', 'RegisterController@registerform')->name('register.form');
        Route::post('register', 'RegisterController@register')->name('register');
    }
);

Route::prefix('student')->namespace('Student')->name('student.')->group(function () {
    Route::middleware(['student:student'])->group(function () {
        Route::get('verification', 'RegisterController@verificationForm')->name('verify');
        Route::get('resend', 'RegisterController@resendCode')->name('resend');
        Route::post('verification', 'RegisterController@verifyPhoneNumber')->name('verify.form');
        Route::get('change-phone', 'RegisterController@changePhoneNumber')->name('verify.change');

        Route::middleware(['phoneVerified'])->group(function () {
            Route::get('home', 'HomeController@home')->name('home');
            Route::delete('deleteStudent/{id}', 'HomeController@deleteStudent')->name('delet_adverts');

            Route::get('request-trial', 'StudentTrialController@index')->name('trial');
            Route::post('request-trial', 'StudentTrialController@store')->name('request-trial');
            Route::get('timetable', 'HomeController@timetable')->name('timetable');
            Route::get('today-sessions', 'HomeController@showTodaySessions')->name('todaySessions');
            Route::get('studentslist', 'HomeController@studentslist')->name('studentslist');
            Route::post('/student-progress', 'StudentProgressController@store')->name('student_progress.store');
            Route::get('library', 'HomeController@library')->name('library');
            Route::post('enter-class', 'HomeController@change_class_status');
            Route::get('billing', 'HomeController@billing')->name('billing');
            Route::get('student-history/{id}', 'HomeController@history')->name('history');
            Route::get('student-history-fillter', 'HomeController@history_fillter')->name('history_fillter');
            Route::get('course-history/{id}', 'HomeController@course_details')->name('course_details');
            Route::post('cancel-request-form', 'HomeController@Cancel_request');
            Route::get('logout', 'LoginController@logout')->name('logout');
            # Profile
            Route::get('profile', 'ProfileController@index')->name('profile.index');
            Route::get('profile-edit', 'ProfileController@edit')->name('profile.edit');
            Route::post('profile-edit', 'ProfileController@update')->name('profile.update');
        });
        Route::get('/chat', [ChatController::class, 'index'])->name('chat');
        Route::get('loadGroupMessages/{chatId}', [ChatController::class, 'loadGroupMessages']);
        Route::post('sendMessage', [ChatController::class, 'sendMessage'])->name('sendMessage');
        Route::DELETE('deleteMessage', [ChatController::class, 'deleteMessage'])->name('deleteMessage'); 
    });
    Route::post('/message-seen ', [ChatController::class, 'messageseen']);
});

Route::prefix('student')->namespace('Student')->name('student.')->group(function () {
    Route::get('pay-invoices/paypal/{id}', 'HomeController@pay_paypal_invoice')->name('pay_invoices');
    Route::get('pay-invoices/online-payment/{id}', 'HomeController@pay_strip_invoice')->name('pay_strip_invoices');
    Route::get('pay-invoices/payment/{id}', 'HomeController@pay_custom')->name('pay_custom');
    Route::post('pay-invoices/strip/get-payment-intents/{invoice_serial}', 'HomeController@createStripeOrderSecetKey')->name('paymentIntents');
    Route::get('attachement/{id}', 'HomeController@attachement')->name('attachement');
    Route::post('invoices/status/success', 'HomeController@success');
    Route::get('invoices/strip/payment/success/{payment_callback}/{secret_key}', 'HomeController@confirm_strip')->name('stripe.success.payment');

    Route::get('payment-success', 'HomeController@paymentsuccess')->name('payment.success');
    Route::get('failed-transaction/{id}', 'HomeController@paymentfailed')->name('payment.failed');
    Route::get('session-class-room/{id}/{userType}', [StartMeetingController::class, 'runMeeting'])->name('session.classRoom');
});
