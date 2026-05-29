<?php

use Illuminate\Support\Facades\Route;
use app\Http\Controllers\LLMController;

Route::get('/', [LLMController::class, 'chat']);
Route::post('/chat/send', [LLMController::class, 'send']);
