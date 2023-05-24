<?php

use Carbon\Carbon;
use Carbon\CarbonTimeZone;
use Carbon\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Nette\Utils\DateTime;


Route::get('/admin', function () {
    return redirect('/management/home');
});

Route::get('management/signin', 'Management\LoginController@index')->name('management.login.form');
Route::post('management/signin', 'Management\LoginController@login')->name('management.login');

Route::get('test',function (){
//    $martinDateFactory = new Factory(['timezone' => 'Europe/London']);
//    $johnDateFactory = new Factory(['timezone' => 'Africa/Cairo']);
//    $gameStart = Carbon::parse('2022-11-24 4:00:00', 'UTC');
//    $toDisplay = $martinDateFactory->make($gameStart);
//    $notificationForJohn = $johnDateFactory->make($gameStart);
//    echo $toDisplay;
//    echo "<br>";
//    echo "<br>";
//    echo $notificationForJohn;

});


Route::prefix('management')->namespace('Management')->name('management.')->middleware(['admin:admin', 'locale'])->group(function () {
    # Home page
    Route::get('home', 'HomeController@index')->name('home');

    # Families
    Route::resource('families', 'StudentController');
    Route::get('family/create-family', 'StudentController@create')->name('create.family'); # just to side menu to add active class

    # show families after filtering Active,deactivate, suspended
    Route::get('families/status/{id}', 'StudentController@oneScope')->name('members.status');
    Route::get('families/restore/{id}', 'StudentController@restore')->name('members.restore');
    Route::put('families/updateData/{id}', 'StudentController@add_missing_data')->name('students.addMissingData');

    # send ajax to get city and timezone when select country (family Form)
    Route::post('/get-country-data','StudentController@getCityTimezone');
    Route::post('/get-timezone','StudentController@getTimeDifference');

    # for general family members
    Route::get('family/members', 'FamilyMemberController@index')->name('members.index');
    Route::get('family/members/{id}', 'FamilyMemberController@show')->name('members.show');
//    Route::get('family/trials/{id}', 'TrialController@show')->name('trials.show');
    Route::DELETE('members/delete/{id}', 'FamilyMemberController@destroy')->name('members.destroy');


    # for family members and trails of one family parent
    Route::prefix('{user}')->group(function () {
        # Family Members routes
        Route::get('members/create', 'FamilyMemberController@create')->name('members.create');
        Route::post('members/store', 'FamilyMemberController@store')->name('members.store');
        Route::get('members/edit/{id}', 'FamilyMemberController@edit')->name('members.edit');
        Route::PATCH('members/update/{id}', 'FamilyMemberController@update')->name('members.update');

        # trials routes
        Route::get('trials/create', 'TrialController@create')->name('trials.create');
        Route::post('trials/store', 'TrialController@store')->name('trials.store');
        Route::get('trials/edit/{id}', 'TrialController@edit')->name('trials.edit');
        Route::PATCH('trials/update/{id}', 'TrialController@update')->name('trials.update');

    });

    # Payments Route
    Route::resource('payments','PaymentController');

    # Countries routes
    Route::resource('location/countries', 'CountriesController');

    # states route
    Route::resource('location/states','StateController');

    # Cities Route
    Route::resource('location/cities','CitieController');

    # Timezone route
    Route::resource('location/timezones','TimezoneController');

    #currencies route
    Route::resource('location/currencies','CurrencieController');

    #languages route
    Route::resource('location/languages','LanguageController');

    #courses route
    Route::resource('settings/courses','CourseController');

    #Bank route
    Route::resource('banks','BankController');

    # all routs of admins
    Route::delete('admins/multiDelete', 'AdminController@multiDelete')->name('admins.multiDelete');
    Route::any('admins/search', 'AdminController@search')->name('admins.search');
    Route::resource('admins', 'AdminController');

    # all routs of teachers
    Route::delete('teachers/multiDelete', 'TeacherController@multiDelete')->name('teachers.multiDelete');
    Route::any('teachers/search', 'TeacherController@search')->name('teachers.search');
    Route::get('teachers/scope/{id}', 'TeacherController@teacherScope')->name('teachers.status');
    Route::resource('teachers', 'TeacherController');
    Route::get('teacher/create-teacher', 'TeacherController@create')->name('create.teachers');

    # logout route
    Route::post('logout', 'LoginController@logout')->name('logout');

});
