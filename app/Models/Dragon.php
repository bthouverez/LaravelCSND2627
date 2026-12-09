<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


// a la fois le DAO et le DTO

class Dragon extends Model
{
    // un Dragon il appartient à un Human
    
    public function human() {
        return $this->belongsTo(Human::class);
    }
}
