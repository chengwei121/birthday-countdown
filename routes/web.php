<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CountdownController;

Route::get('/', [CountdownController::class, 'index']);
Route::post('/set-birthday', [CountdownController::class, 'setBirthday'])->name('set.birthday');
Route::post('/add-wish', [CountdownController::class, 'addWish'])->name('add.wish');
Route::post('/clear-birthday', [CountdownController::class, 'clearBirthday'])->name('clear.birthday');
Route::post('/update-custom-message', [CountdownController::class, 'updateCustomMessage'])->name('update.custom_message');
