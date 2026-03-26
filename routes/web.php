<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::loginUsingId(1);
Route::get('/', function () {
  return view('welcome');
});


Route::post('/invoke-agent', [\App\Http\Controllers\AgentController::class, 'callAgent'])->name('invoke.agent');
Route::get('/ai/project-generator', [\App\Http\Controllers\AgentController::class, 'projectGenerator'])->name('invoke.project-generator');
Route::get('/ai/product', [\App\Http\Controllers\AgentController::class, 'productInfo'])->name('invoke.product');
