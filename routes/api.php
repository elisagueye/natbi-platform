<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaiementController;

Route::post('/paydunya/webhook', [PaiementController::class, 'notifier']);