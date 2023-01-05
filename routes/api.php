<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HelperController;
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

Route::controller(AdminController::class)->group(function () {
    Route::post('testimonial/create', 'createTestimonial');
    Route::post('exco/create', 'createExco');
    Route::post('news/create', 'createNews');
    Route::post('achievement/create', 'createAchievement');
    Route::post('requirement/ub-calendar', 'uploadUBCalendar');
    Route::post('requirement/create', 'uploadRequirement');
    Route::post('department/create', 'createDepartment');
    Route::post('option/create/{dept_id}', 'createOption');
});

Route::controller(HelperController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::put('comment/{id}', 'comment')->middleware('auth:sanctum');
});