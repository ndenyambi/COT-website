<?php

use App\Http\Controllers\HelperController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::controller(MainController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('about', 'about')->name('about');
        Route::match(['GET', 'POST'], 'contact', 'contact')->name('contact');
        Route::get('how-to-register', 'apply')->name('apply');
        Route::get('undergraduate/{dept}/{option}', 'undergraduate')->name('undergraduate');
        Route::get('postgraduate/{dept}/{option}', 'postgraduate')->name('postgraduate');
        Route::get('continuous-training/{option}', 'continuousTraining')->name('continuous-training');
        Route::get('/excos/{academic_year}/{type}', 'excos')->name('excos');
        Route::get('news', 'news')->name('news');
        Route::get('news/{title}', 'singleNews')->name('single-news');
        Route::get('/{department}/requirements', 'requirements')->name('requirements');
        Route::get('achievements', 'achievements')->name('achievements');
        Route::get('staffs', 'staffs')->name('staffs');
        Route::get('staffs/{name}', 'staff')->name('staff');
    });

Route::controller(HelperController::class)
    ->prefix('helper')
    ->group(function () {
        Route::post('change-year', 'changeYear')->name('change-year');
        Route::post('change-department', 'changeDepartment')->name('change-department');
        Route::get('login', 'login');
        Route::get('like/{id}', 'like')->middleware('auth');
        Route::put('comment/{id}', 'comment')->middleware('auth');
    });