<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pokemon;
use App\Models\Pokedex;


class PokemonController extends Controller
{
    


    public function index() {

        $pokemons = Pokemon::paginate(15);

        return view('pokemons.index', compact('pokemons'));
    }


    public function create() {
        $pokedex = Pokedex::all();
        return view('pokemons.create', compact('pokedex'));
    }

    public function show(Pokemon $pokemon) {
        return view('pokemons.show', compact('pokemon'));
    }



    public function store() {
        // valide les données
        request()->validate([
            'pokedex_id' => ['required', 'integer', 'max:151', 'min:1'],
            'height' => ['required', 'decimal:2'],
            'weight' => ['required', 'decimal:2'],
            'image' => [],
            'is_shiny' => [],
            'captured_at' => ['required', 'date'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'life' => ['required', 'integer'],
            'genre' => ['required', 'boolean'],
        ]);


        // persister les données
        $pok = new Pokemon;
        $pok->height = request('height');
        $pok->weight = request('weight');
        $pok->image = request('image');
        $pok->life = request('life');
        $pok->genre = request('genre');
        $pok->captured_at = request('captured_at');
        $pok->level = request('level');
        $pok->is_shiny = request('is_shiny') == "on" ? 1 : 0;
        $pok->pokedex_id = request('pokedex_id');
        $pok->save();
        return redirect('/pokemons/'.$pok->id);
    }


    public function edit(Pokemon $pokemon) {
        return view('pokemons.edit', compact('pokemon'));
    }

    public function update(Pokemon $pokemon) {
        // valide les données
        request()->validate([
            
            'height' => ['required', 'decimal:2'],
            'weight' => ['required', 'decimal:2'],
            'image' => [],
            'is_shiny' => [],
            'captured_at' => ['required', 'date'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'life' => ['required', 'integer'],
            'genre' => ['required', 'boolean'],
        ]);


        // persister les données
        $pokemon->height = request('height');
        $pokemon->weight = request('weight');
        $pokemon->image = request('image');
        $pokemon->life = request('life');
        $pokemon->genre = request('genre');
        $pokemon->captured_at = request('captured_at');
        $pokemon->level = request('level');
        $pokemon->is_shiny = request('is_shiny') == "on" ? 1 : 0;
        $pokemon->save();
        return redirect('/pokemons/'.$pokemon->id);

    }

    public function destroy(Pokemon $pokemon) {
        $pokemon->delete();
        return redirect('/pokemons');
    }


}
