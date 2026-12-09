<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Human extends Model
{
    /** @use HasFactory<\Database\Factories\HumanFactory> */
    use HasFactory;


    // un Human dresse 0 ou plusieurs Dragons
    // un Human a plusieurs Dragons
    public function dragons() {
        return $this->hasMany(Dragon::class);
    }
}
