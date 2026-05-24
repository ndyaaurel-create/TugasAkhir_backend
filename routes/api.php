<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PoopRecordController;
use App\Http\Controllers\Api\WaterRecordController;
use App\Http\Controllers\Api\FoodRecordController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\WeeklyAnalysisController;
use App\Http\Controllers\Api\MonthlyAnalysisController;
use App\Http\Controllers\Api\DashboardController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/poop-records', [PoopRecordController::class, 'index']);
    Route::post('/poop-records', [PoopRecordController::class, 'store']);
    
    Route::get('/poop-records/today', [PoopRecordController::class, 'today']);
    Route::get('/poop-records/history', [PoopRecordController::class, 'history']);

    Route::get('/poop-records/{id}', [PoopRecordController::class, 'show']);
    Route::put('/poop-records/{id}', [PoopRecordController::class, 'update']);
    Route::delete('/poop-records/{id}', [PoopRecordController::class, 'destroy']);

    Route::get('/water-records', [WaterRecordController::class, 'index']); // menampilkan data ke front-end
    Route::post('/water-records', [WaterRecordController::class, 'store']); // menambahkan data ke database

    Route::get('/water-records/today', [WaterRecordController::class, 'today']);
    Route::get('/water-records/history', [WaterRecordController::class, 'history']);

    Route::get('/water-records/{id}', [WaterRecordController::class, 'show']); //melihat detail data di front-end
    Route::put('/water-records/{id}', [WaterRecordController::class, 'update']); //mengubah data yg sudah ada di database
    Route::delete('/water-records/{id}', [WaterRecordController::class, 'destroy']); //menghapus data yg sudah ada pada database

    Route::get('/food-records', [FoodRecordController::class, 'index']);
    Route::post('/food-records', [FoodRecordController::class, 'store']);

    Route::get('/food-records/date/{date}', [FoodRecordController::class, 'byDate']);

    Route::get('/food-records/{id}', [FoodRecordController::class, 'show']);
    Route::put('/food-records/{id}', [FoodRecordController::class, 'update']);
    Route::delete('/food-records/{id}', [FoodRecordController::class, 'destroy']);

    Route::post('/notifications/generate',[NotificationController::class,'generateDailyNotifications']);
    Route::get('/notifications',[NotificationController::class,'index']);
    Route::get('/notifications/{id}',[NotificationController::class,'show']);
    Route::put('/notifications/{id}/read',[NotificationController::class,'markAsRead']);
    Route::delete('/notifications/{id}',[NotificationController::class,'destroy']);

    Route::get('/weekly-analyses', [WeeklyAnalysisController::class, 'index']);
    Route::post('/weekly-analyses', [WeeklyAnalysisController::class, 'store']);
    Route::get('/weekly-analyses/{id}', [WeeklyAnalysisController::class, 'show']);
    Route::put('/weekly-analyses/{id}', [WeeklyAnalysisController::class, 'update']);
    Route::delete('/weekly-analyses/{id}', [WeeklyAnalysisController::class, 'destroy']);

    Route::get('/monthly-analyses', [MonthlyAnalysisController::class,'index']);
    Route::post('/monthly-analyses', [MonthlyAnalysisController::class,'store']);
    Route::get('/monthly-analyses/{id}', [MonthlyAnalysisController::class,'show']);
    Route::put('/monthly-analyses/{id}', [MonthlyAnalysisController::class,'update']);
    Route::delete('/monthly-analyses/{id}', [MonthlyAnalysisController::class,'destroy']);

    Route::get('/dashboard', [DashboardController::class, 'index']);
});