<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainer;


class TrainerController extends Controller
{
    
    public function create() {
        return view('trainers.create');
    }

    public function show(int $trainer) {
        $trainer = Trainer::find($trainer)->with('pokemons')->get()->where('id', $trainer)->first();
        return view('trainers.show', compact('trainer'));
    }

    public function index() {
        $trainers = Trainer::all();
        return view('trainers.index', compact('trainers'));
    }

    public function store() {
        // valide les données
        request()->validate([
            'name' => ['required', 'min:2', 'max:25'],
            'genre' => ['required', 'boolean'],
            'level' => ['required', 'integer', 'min:1', 'max:99'],
            'image' => ['nullable'],
        ]);

        // créer le dresseur et le sauvegarder
        $t = new Trainer;
        $t->name = request('name');
        $t->genre = request('genre');
        $t->level = request('level');
        $t->image = request('image');
        $t->save();
        return redirect('/trainers/'.$t->id);
    }

    public function edit(Trainer $trainer) {
        return view('trainers.edit', compact('trainer'));
    }

    public function update(Trainer $trainer) {
        // valide les données
        request()->validate([
            'name' => ['required', 'min:2', 'max:25'],
            'genre' => ['required', 'boolean'],
            'level' => ['required', 'integer', 'min:1', 'max:99'],
            'image' => ['nullable'],
        ]);

        // mettre à jour le dresseur et le sauvegarder
        $trainer->name = request('name');
        $trainer->genre = request('genre');
        $trainer->level = request('level');
        $trainer->image = request('image');
        $trainer->save();
        return redirect('/trainers/'.$trainer->id);
    }

    public function destroy(Trainer $trainer) {
        $trainer->delete();
        return redirect('/trainers');
    }
}
