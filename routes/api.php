<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\WebhookController;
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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('register', [AdminController::class, 'register'])->name('register');
Route::post('check-email', [AdminController::class, 'checkEmail'])->name('check-email');
Route::post('check-billingemail', [AdminController::class, 'checkBillingEmail'])->name('check-billingemail');


Route::post('server/registration-ghl', [ServerController::class, 'ghlServerRegister'])->name('ghlServerRegister');

Route::prefix('webhooks')->group(function () {
    Route::post('update-recording-order', [WebhookController::class, 'updateRecordingOrder'])->name('updateRecordingOrder');
});
