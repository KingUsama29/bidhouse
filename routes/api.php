<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BidController;
use App\Models\Item;

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){

    Route::get('/me',[AuthController::class,'me']);
    Route::post('/logout',[AuthController::class,'logout']);

    Route::get('/items',[ItemController::class,'index']);
    Route::get('/items/{item}', [ItemController::class, 'show']);

    Route::middleware('role:admin')->group(function(){
        Route::post('/items',[ItemController::class,'store']);
        Route::put('/items/{item}',[ItemController::class, 'update']);
        Route::delete('/items/{item}',[ItemController::class, 'destroy']);
        Route::post('items/{item}/close',[ItemController::class, 'close']); 
    });

    Route::post('/items/{item}/bids',[BidController::class,'store']);
});