<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\Management\HomeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
Route::get('get-user-info', function () {
    $user = Auth::guard('management-api')->user();
    if ($user) {
        return $user;
    } else {
        return  response()
            ->json([
                "status" => 404,
                "msg" => "user not found",
            ]);
    }
});
Route::prefix('v1/employee')->group(function () {
    // Route::prefix('screens')->controller(HomeController::class)->group(function () {
    //     Route::post('home', 'homePage');

    //     Route::post('profile', 'profile');
    //     Route::post('profile_edit', 'profileEdit');
    //     Route::post('upload_image', 'uploadProfileImage');

    //     Route::prefix('families')->group(function () {
    //         Route::post('get_families', 'getFamilies');
    //         Route::post('get_student', 'getStudent');
    //         Route::post('profile', 'getFamilyProfile');
    //         Route::prefix('reports')->group(function () {
    //             Route::post('report_details', 'reportDetails');
    //             Route::post('reports_by_family', 'reportDetailFamily');
    //             Route::post('reports_by_family_specific', 'reportDetailFamilyByDateAndCourse');
    //             Route::post('reports_by_student', 'reportDetailStudent');
    //         });
    //     });

    //     Route::post('get_teachers', 'getTeachers');
    // });
    // Route::post('get_users', [HomeController::class, 'getUsers']);
});
