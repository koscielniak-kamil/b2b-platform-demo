<?php

declare(strict_types=1);

use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth'], function () {
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    //    Route::get('/user', function (Request $request) {
    //        return $request->user();
    //    });
});
