<?php

use App\Http\Controllers\TransactionController;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Managecontroller;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('transaksi', TransactionController::class);