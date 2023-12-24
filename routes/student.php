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
Route::get('student/register', 'Student\LoginController@registerform')->name('student.register.form');
Route::post('student/signin', 'Student\LoginController@login')->name('student.login');
Route::post('student/register', 'Student\LoginController@register')->name('student.register');

Route::prefix('student')->namespace('Student')->name('student.')->middleware(['student:student'])->group(function () {

    Route::get('home', 'HomeController@home')->name('home');
    Route::get('timetable', 'HomeController@timetable')->name('timetable');
    Route::get('studentslist', 'HomeController@studentslist')->name('studentslist');
    Route::get('library', 'HomeController@library')->name('library');
    Route::post('enter-class', 'HomeController@change_class_status');
    Route::get('billing', 'HomeController@billing')->name('billing');
    Route::get('student-history/{id}', 'HomeController@history')->name('history');
    Route::get('course-history/{id}', 'HomeController@course_details')->name('course_details');
    Route::get('privacy', 'HomeController@privacyPolicy')->name('privacy');
    Route::post('cancel-request-form', 'HomeController@Cancel_request');
    Route::post('logout', 'LoginController@logout')->name('logout');

});

Route::prefix('student')->namespace('Student')->name('student.')->group(function () {
    Route::get('pay-invoices/paypal/{id}', 'HomeController@pay_paypal_invoice')->name('pay_invoices');
    Route::get('pay-invoices/online-payment/{id}', 'HomeController@pay_strip_invoice')->name('pay_strip_invoices');
    Route::post('pay-invoices/strip/get-payment-intents/{invoice_serial}', 'HomeController@createStripeOrderSecetKey')->name('paymentIntents');

    Route::post('invoices/status/success', 'HomeController@success');
    Route::get('invoices/strip/payment/success/{payment_callback}', 'HomeController@confirm_strip')->name('stripe.success.payment');

    Route::get('payment-success', 'HomeController@paymentsuccess')->name('payment.success');
    Route::get('failed-transaction/{id}', 'HomeController@paymentfailed')->name('payment.failed');

});
