<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homeController;


Route::get('/', [homeController::class, 'my_home']);

Route::get('/home', [homeController::class, 'index']);
Route::get('/add_food', [AdminController::class, 'add_food']);
Route::post('/upload_food', [AdminController::class, 'upload_food']);
Route::get('/view_food', [AdminController::class, 'view_food']);
Route::get('/delete_food/{id}', [AdminController::class, 'delete_food']);
Route::get('/update_food/{id}', [AdminController::class, 'update_food']);
Route::post('/update_food/{id}', [AdminController::class, 'update']);
Route::post('/add_cart/{id}', [homeController::class, 'add_cart']);
Route::get('/my_cart', [homeController::class, 'my_cart']);
Route::get('/remove_cart/{id}', [homeController::class, 'remove_cart']);
Route::post('/confirm_order', [homeController::class, 'confirm_order']);
Route::get('/orders', [AdminController::class, 'orders']);
Route::get('/on_the_way/{id}', [AdminController::class, 'on_the_way']);
Route::get('/delivered/{id}', [AdminController::class, 'delivered']);
Route::get('/cancel/{id}', [AdminController::class, 'cancel']);
Route::post('/book_table', [homeController::class, 'book_table']);
Route::get('/reservations', [AdminController::class, 'reservations']);



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
