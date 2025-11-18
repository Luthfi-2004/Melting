<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DashboardComponent; // <-- Panggil komponen Dashboard

// Ini adalah route baru Anda
Route::get('/', DashboardComponent::class)->name('dashboard');