<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardComponent;
use App\Livewire\MeltingCharging;
use App\Livewire\DailyReport;


Route::get('/', DashboardComponent::class)->name('dashboard');
Route::get('/melting-charging', MeltingCharging::class)->name('melting.charging');
Route::get('/daily-report', DailyReport::class)->name('daily.report');