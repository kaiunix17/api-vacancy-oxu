<?php

use App\Http\Controllers\Categories\CategoryController;
use App\Http\Controllers\CV\CvController;
use App\Http\Controllers\Emails\EmailController;
use App\Http\Controllers\Vacancies\VacancyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('categories',[CategoryController::class,'getAllCategory']);
Route::get('vacancies',[VacancyController::class,'getAllVacancyPaginate']);
Route::get('category/{category_id}/vacancies',[VacancyController::class,'getAllVacancyForCategory']);
Route::post('cv/store',[CvController::class,'store']);
Route::post('email/store',[EmailController::class,'store']);
