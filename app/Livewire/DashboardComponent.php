<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout; 
use Livewire\Attributes\Title;  

#[Layout('components.layouts.app')] // <-- Beritahu dia untuk pakai layout app.blade.php
#[Title('Dashboard - AICC')] // <-- Atur judul halaman
class DashboardComponent extends Component
{
    public function render()
    {
        return view('livewire.dashboard-component');
    }
}