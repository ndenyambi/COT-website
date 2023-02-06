<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GoogleController;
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

Route::domain('admin.' . env('APP_SUB_URL'))->group(function () {
    Route::controller(AdminController::class)->group(function () {
        Route::match(['GET', 'POST'], '/', 'index')->name('admin-index');
        Route::middleware(['admin'])->group(function () {
            Route::match(['GET', 'POST'], '/staff/create', 'createStaff')->name('admin-staff-create');
            Route::get('/staffs', 'staffs')->name('admin-staffs');
            Route::delete('/staffs/{id}', 'deleteStaff')->name('admin-staff-delete');
            Route::get('/testimonials', 'testimonials')->name('admin-testimonials');
            Route::delete('/testimonials/{id}', 'deleteTestimonial')->name('admin-testimonial-delete');
            Route::match(['GET', 'POST'], '/testimonial/create', 'createTestimonial')->name('admin-testimonial-create');
            Route::get('/excos', 'excos')->name('admin-excos');
            Route::delete('/excos/{id}', 'deleteExco')->name('admin-exco-delete');
            Route::match(['GET', 'POST'], '/exco/create', 'createExco')->name('admin-exco-create');
            Route::get('/news', 'news')->name('admin-news');
            Route::delete('/news/{id}', 'deleteNews')->name('admin-news-delete');
            Route::match(['GET', 'POST'], '/news/create', 'createNews')->name('admin-news-create');
            Route::get('/achievements', 'achievements')->name('admin-achievements');
            Route::delete('/achievements/{id}', 'deleteAchievement')->name('admin-achievement-delete');
            Route::match(['GET', 'POST'], '/achievement/create', 'createAchievement')->name('admin-achievement-create');
            Route::get('/requirements', 'requirements')->name('admin-requirements');
            Route::delete('/requirements/{id}', 'deleteRequirement')->name('admin-requirement-delete');
            Route::delete('/calendar/{id}', 'deleteCalendar')->name('admin-calendar-delete');
            Route::match(['GET', 'POST'], '/requirement/create', 'uploadRequirement')->name('admin-requirement-create');
            Route::match(['GET', 'POST'], '/department/create', 'createDepartment')->name('admin-department-create');
            Route::match(['GET', 'POST'], '/option/create', 'createOption')->name('admin-department-option-create');
            Route::get('/courses', 'courses')->name('admin-courses');
            Route::delete('/courses/{id}', 'deleteCourse')->name('admin-course-delete');
            Route::match(['GET', 'POST'], '/course/create', 'createCourse')->name('admin-course-create');
            Route::get('/frequently-asked-questions', 'faqs')->name('admin-faqs');
            Route::delete('/faqs/{id}', 'deleteFaq')->name('admin-faq-delete');
            Route::match(['GET', 'POST'], '/faq/create', 'createFaq')->name('admin-faq-create');
            Route::post('/communique', 'communique')->name('admin-communique');
            Route::post('/calendar', 'uploadCalendar')->name('admin-calendar');
            Route::get('/developers', 'developers')->name('admin-developers');
            Route::delete('/developers/{id}', 'deleteDeveloper')->name('admin-developer-delete');
            Route::match(['GET', 'POST'], '/developer/create', 'createDeveloper')->name('admin-developer-create');
        });
    });

    Route::controller(HelperController::class)
        ->middleware(['admin'])
        ->group(function () {
            Route::post('/add-skill', 'addSkill');
            Route::post('/add-book-publication', 'addBookOrPublication');
            Route::post('/upload/image', 'uploadImage')->name('image-upload');
        });
});

Route::controller(MainController::class)
    ->group(function () {
        Route::get('/excos/{academic_year}/{type}', 'excos')->name('excos');
        Route::get('/news/{title}', 'singleNews')->name('single-news');
        Route::get('/', 'index')->name('index');
        Route::get('/about', 'about')->name('about');
        Route::match(['GET', 'POST'], '/contact', 'contact')->name('contact');
        Route::get('/how-to-register', 'apply')->name('apply');
        Route::get('/{type}/{dept}/{option}', 'departmentalPrograms')->name('departmental-programs');
        Route::get('/continuous-training/{option}', 'continuousTraining')->name('continuous-training');
        Route::get('/news', 'news')->name('news');
        Route::get('/{department}/requirements', 'requirements')->name('requirements');
        Route::get('/achievements', 'achievements')->name('achievements');
        Route::get('/staffs', 'staffs')->name('staffs');
        Route::get('/staffs/{name}', 'staff')->name('staff');
    });

Route::controller(HelperController::class)
    ->prefix('helper')
    ->group(function () {
        Route::post('change-year', 'changeYear')->name('change-year');
        Route::post('change-department', 'changeDepartment')->name('change-department');
        Route::get('login', 'login');
        Route::get('like/{id}', 'like')->middleware('auth');
        Route::put('comment/{id}', 'comment')->middleware('auth');
        Route::post('logout', 'logout')->name('logout');
    });

Route::controller(GoogleController::class)
    ->prefix('google')
    ->group(function () {
        Route::get('/redirect', 'redirect');
        Route::get('/callback', 'callback');
    });