<?php
use Illuminate\Support\Facades\Route;
Route::post('/payment/callback', [App\Http\Controllers\PaymentCallbackController::class,'handle']);