<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Student\AuthController;
use App\Http\Controllers\API\Student\ChatController;
use App\Http\Controllers\API\Student\HomeController;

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

Route::controller(AuthController::class)->group(function () {
    Route::post('student-login', 'login');
    Route::post('student-logout', 'logout');
    Route::post('student-refresh', 'refresh');
    Route::get('me', [AuthController::class,'me']);
    Route::post('sign-up', 'register');


    // Route::get('chatStudent', [AuthController::class, 'chatStudent']);
    Route::get('showGroup', [ChatController::class, 'showGroup']);
    Route::get('chatStudent', [ChatController::class, 'chatStudent']);
    Route::post('storeMessage', [ChatController::class, 'storeMessage']);
    Route::put('changeStatusSeen/{id}', [ChatController::class, 'changeStatusSeen']);
    
    Route::get('unSeenMessage/{chatId}', [ChatController::class, 'unSeenMessage']);
    Route::get('findMessageGroup/{id}', [ChatController::class, 'findMessageGroup']);



    Route::prefix('auth')->controller(HomeController::class)->group(function () {
        Route::get('student-home-page', 'homePage');
        // TimeTablePage
        Route::get('student-time-table-page', 'TimeTablePage');
        Route::post('cancel-request', 'cancelRequest');
        Route::post('get-requests', 'get_request_cancel');
        Route::post('set-requests', 'set_request_seen');
        Route::post('enter-class', 'set_enter_class');
        Route::post('subscription', 'subscription');
        Route::post('approve-request', 'approve_request');

        Route::post('save-token-fmc', 'save_token');
        Route::get('get-all-notify', 'UserNotifay');




    });

});


