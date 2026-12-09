<?php

use App\Http\Controllers\DomainController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/domain/check', [DomainController::class, 'check'])
    ->middleware('throttle:30,1')
    ->name('domain.check');

Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('leads.store');
