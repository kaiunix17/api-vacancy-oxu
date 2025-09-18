<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Categories\CategoryController;
use App\Http\Controllers\CV\CvController;
use App\Http\Controllers\Emails\EmailController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Vacancies\VacancyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'auth'])->name('auth.login');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::put('/dashboard/vacancies/{vacancy}/status', [VacancyController::class, 'updateStatus'])
    ->name('dashboard.vacancies.updateStatus');

Route::group(['prefix' => 'dashboard','as' => 'dashboard.', 'middleware' => ['auth:sanctum', 'admin']], function () {
    Route::get('index', [HomeController::class, 'index'])->name('home');
    Route::resource('categories',CategoryController::class);
    Route::resource('vacancies',VacancyController::class);
    Route::get('cv/index',[CvController::class,'index'])->name('cv.index');
    Route::get('cv/check/{cv_id}',[CvController::class,'checkedCv'])->name('cv.check');
    Route::get('cv/download/{cv_id}',[CvController::class,'downloadFile'])->name('cv.download');
    Route::get('users/email',[EmailController::class,'index'])->name('users.email');
});
