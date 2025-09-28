<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TempController;
use App\Http\Controllers\TermController;
use App\Http\Controllers\UserController;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {return Inertia::render('welcome');})->name('home');


Route::middleware(['auth', 'verified'])->group(function () {

Route::get('dash',[TempController::class,'dash'])->name('dash');
Route::resource('clients', ClientController::class);
Route::resource('projects', ProjectController::class);
Route::resource('tasks', TaskController::class);
Route::resource('users', UserController::class)->middleware('role:admin');


Route::get('terms', [TermController::class,'index']);
Route::post('terms', [TermController::class,'store']);


Route::get('notifications', [NotificationController::class,'index']);
Route::put('notifications/{notification}', [NotificationController::class,'update'])
    ->name('notifications');
Route::delete('notifications', [NotificationController::class,'destroy'])
    ->name('DeleteNotifications');

Route::group(['prefix' => 'media', 'as' => 'media.'], function () {
Route::post('{model}/{id}/upload',[MediaController::class,'upload']);
Route::get('{mediaItem}/download', [MediaController::class, 'download'])->name('download');
Route::get('index', [MediaController::class, 'index']);
Route::delete('{model}/{id}/{mediaItem}/delete', [MediaController::class, 'destroy'])->name('delete');
});

Route::get('scope',[TempController::class,'test_scope']);
Route::get('mutators',[TempController::class,'test_mutators']);
Route::get('accessor',[TempController::class,'test_accessor']);
Route::get('initials',[TempController::class,'test_initials']);
Route::get('mailable',[TempController::class,'test_mailable']);












    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
