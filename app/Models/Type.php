<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    
    public function pokedex() {
        return $this->belongsToMany(Pokedex::class, 'pokedex_types');
    }
}
