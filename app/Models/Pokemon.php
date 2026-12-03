<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Database\Factories\PokemonFactory;

class Pokemon extends Model
{
    use HasFactory;
    
    protected $table = 'pokemons';
    protected $with = ['trainer', 'pokedex'];

    //


    public function trainer() {
        return $this->belongsTo(Trainer::class);
    }

    public function pokedex() {
        return $this->belongsTo(Pokedex::class);
    }
}
