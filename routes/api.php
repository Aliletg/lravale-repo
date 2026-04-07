<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [LoginController::class, 'login']);
Route::apiResource('products', ProductController::class);

// FCM - guardar token (requiere estar autenticado)
Route::post('fcm-token', [NotificationController::class, 'saveToken'])
    ->middleware('auth:sanctum');

// FCM - enviar notificación desde panel admin
Route::post('send-notification', [NotificationController::class, 'sendNotification'])
    ->middleware('auth:sanctum');

// FCM - listar usuarios con token para el panel admin
Route::get('users-with-token', [NotificationController::class, 'getUsers'])
    ->middleware('auth:sanctum');

    