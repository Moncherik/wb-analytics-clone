<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WBController;

Route::controller(WBController::class)->group(function(){
    Route::get('/stocks', 'getStocks');
    Route::get('/orders', 'getOrders');
    Route::get('/sales', 'getSales');
    Route::get('/incomes', 'getIncomes');
});