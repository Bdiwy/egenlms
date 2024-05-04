<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Management\SupportController;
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

// Route::get('supp', function(){
//     return "sjkdghek";
// });
// Route::get('/api/form-data', [SupportController::class, 'getFormData'])->name('api.form.data');



use App\Http\Controllers\API\Management\HomeController;
use App\Http\Controllers\Management\NewRequestController;

Route::prefix('whatsapp')->post('reviews', [HomeController::class, 'whatsappReviews']);

Route::post('/store-new-request', [NewRequestController::class, 'storeFromWordPress']);
