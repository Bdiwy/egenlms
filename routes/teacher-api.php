<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Teacher\AuthController;
use App\Http\Controllers\API\Teacher\HomeController;
use App\Http\Controllers\API\Teacher\ChatApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::prefix('/teacher')->controller(HomeController::class)->group(function () {
    Route::post('home', 'home');
    Route::post('filter', 'filter');
    Route::post('privacy-policy', 'privacyAndPolicy');

    Route::prefix('session')->group(function () {
        Route::post('cancel', 'cancelRequest');
        Route::post('end', 'endClass');
        Route::post('absent', 'absentClass');
        Route::post('cancel/set_seen', 'set_request_seen');
        Route::post('cancel/action', 'cancel_action');
    });

    Route::post('notifications/get', 'getNotifications');
    Route::post('set_seen', 'set_seen');

    Route::post('schedule', 'getSchedule');

    Route::prefix('profile')->group(function () {
        Route::prefix('profile_family')->group(function () {
            Route::post('profile', 'profile');
            Route::post('profile_edit', 'profileEdit');
            Route::post('upload_image', 'uploadProfileImage');
        });
        Route::prefix('profile_students')->group(function () {
            Route::post('profile', 'studentProfile');
            Route::post('profile_edit', 'studentProfileEdit');
            Route::post('upload_image', 'uploadStudentProfileImage');
        });
    });

    Route::prefix('chat')->controller(ChatApiController::class)->group(function () {
        Route::post('/get-chats', 'chats');
        Route::post('/get-messages', 'loadGroupMessages');
        Route::post('sendMessage',  'sendMessage');
        Route::DELETE('deleteMessage', 'deleteMessage');
    });

    Route::prefix('reports')->group(function () {
        Route::post('report_details', 'reportDetails');
        Route::post('reports_by_family', 'reportDetailFamily');
        Route::post('reports_by_family_specific', 'reportDetailFamilyByDateAndCourse');
        Route::post('reports_by_student', 'reportDetailStudent');
    });

    // TimeTablePage
    Route::get('student-time-table-page', 'TimeTablePage');
    Route::post('enter-class', 'set_enter_class');
    Route::post('subscription', 'subscription');
    Route::post('approve-request', 'approve_request');

    Route::post('save-token-fmc', 'save_token');
    Route::get('get-all-notify', 'UserNotifay');
    Route::post('get_users', 'getUsers');
});

Route::post('v1/family/forms/free_trial', [HomeController::class, 'freeTrial']);
