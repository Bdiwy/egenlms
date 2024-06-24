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
Route::prefix('teacher')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::post('login', 'login');
        Route::post('register', 'register');
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
        Route::get('me', [AuthController::class, 'me']);
    });
    
    Route::prefix('auth')->controller(HomeController::class)->group(function () {
        Route::post('home-page', 'homePage');
        // TimeTablePage
        Route::get('time-table-page', 'TimeTablePage');
        Route::post('cancel-request','cancelRequest');
        Route::post('get-requests', 'get_request_cancel');

        Route::post('set-requests', 'set_request_seen');
        Route::post('enter-class', 'set_enter_class');
        Route::post('end-class', 'classes_end');
        Route::post('absent-class', 'classes_absent');
        Route::post('approve-request', 'approve_request');

        Route::post('save-token-fmc', 'save_token');
        Route::get('get-all-notify', 'UserNotifay');

        Route::prefix('chat')->controller(ChatApiController::class)->group(function () {
            Route::post('/get-chats', 'chats');
            Route::post('/get-messages', 'loadGroupMessages');
            Route::post('sendMessage',  'sendMessage');
            Route::DELETE('deleteMessage', 'deleteMessage');
        });

    });

    
});
