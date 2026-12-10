<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokedex extends Model
{
    protected $table = 'pokedex';

    public function pokemons() {
        return $this->hasMany(Pokemon::class);
    }

    public function types() {
        return $this->belongsToMany(Type::class, 'pokedex_types');
    }
}
