<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function (){
    Route::get('gg',[UserController::class,'create']);
    Route::apiResource('users', UserController::class);
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('clients', ClientController::class);

    Route::get('terms', [TermController::class,'index']);
    Route::post('terms', [TermController::class,'store']);

    Route::group(['prefix' => 'media', 'as' => 'media.'], function () {

        Route::post('{model}/{id}/upload',[MediaController::class,'upload']);
        Route::get('{mediaItem}/download', [MediaController::class, 'download']);
        Route::get('index', [MediaController::class, 'index']);
        Route::delete('{mediaItem}/delete', [MediaController::class, 'destroy'])->name('delete');
    });

    Route::get('notifications', [NotificationController::class,'index']);
    Route::put('notifications/{notification}', [NotificationController::class,'update']);
    Route::delete('notifications', [NotificationController::class,'destroy']);

});

Route::post('login', [UserController::class, 'login']);


