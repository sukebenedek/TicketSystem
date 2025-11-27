<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register',[AuthController::class,'register']);
Route::post('login',[AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    // védett utvonalak
    Route::post('logout',[AuthController::class,'logout']);

    Route::get('tickets',[TicketController::class,'index']);

    Route::post('tickets',[TicketController::class,'store']);

    Route::get('ticket/{id}',[TicketController::class,'show']);
    Route::put('ticket/{id}',[TicketController::class,'update']);
    Route::middleware('can:adminAccess,App\Models\User')->group(function(){
        Route::delete('ticket/{id}',[TicketController::class,'destroy']);
        Route::get("users",[AuthController::class,'index']);
    });
});











