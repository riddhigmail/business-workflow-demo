<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

Route::get('/',[DemoController::class,'home'])->name('demo.home');
Route::post('/demo/industry',[DemoController::class,'industry'])->middleware('throttle:20,1');
Route::post('/demo/role',[DemoController::class,'role'])->middleware('throttle:30,1');
Route::post('/demo/lead',[DemoController::class,'lead'])->middleware('throttle:30,1');
Route::post('/demo/lead/{id}',[DemoController::class,'stage'])->middleware('throttle:30,1');
Route::post('/demo/task/{id}',[DemoController::class,'task'])->middleware('throttle:30,1');
Route::post('/demo/simulate',[DemoController::class,'simulate'])->middleware('throttle:20,1');
Route::post('/demo/reset',[DemoController::class,'reset'])->middleware('throttle:10,1');
Route::get('/demo/api/leads',[DemoController::class,'api'])->middleware('throttle:60,1');
Route::get('/demo/quote/{id}',[DemoController::class,'quote'])->middleware('throttle:60,1');
