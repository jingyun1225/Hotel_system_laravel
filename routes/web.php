<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', function () {
    return view('adminPage');
})->name('adminPage');

Route::resource('rooms', App\Http\Controllers\RoomController::class);

Route::patch('/rooms/{room}/status', [App\Http\Controllers\RoomController::class, 'changeStatus'])->name('rooms.changeStatus');
