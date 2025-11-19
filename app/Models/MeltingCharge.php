<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeltingCharge extends Model
{
    use HasFactory;

    /**
     * Hapus perlindungan mass assignment.
     * Ini aman karena kita mengontrol data via $newCharge di Livewire.
     */
    protected $guarded = [];
}