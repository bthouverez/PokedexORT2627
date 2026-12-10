@extends('layouts.layout-hyperspace')

@section('title', 'Update pokemon')

@section('content')
    <h1>Updating {{ $pokemon->pokedex->name }}</h1>

    <form method="post" action="/pokemons/{{ $pokemon->id }}">
        @method('patch')
        
        <br><input type="text" name="height" 
        placeholder="Height" value="{{ old('height') ?? $pokemon->height }}"
        @error('height') style="border: 1px solid red"  @enderror/>
        @error('height') <strong>{{ $message }}</strong> @enderror

        <br><input type="text" name="weight" placeholder="Weight" value="{{ old('weight') ?? $pokemon->weight }}" 
        @error('weight') style="border: 1px solid red"  @enderror/>
        @error('weight') <strong>{{ $message }}</strong> @enderror


        <br><input type="text" name="image" placeholder="Image URL" value="{{ old('image') ?? $pokemon->image }}" 
        @error('image') style="border: 1px solid red"  @enderror/>
        @error('image') <strong>{{ $message }}</strong> @enderror


        <br><input type="text" name="life" placeholder="Life" value="{{ old('life') ?? $pokemon->life }}"@error('life') style="border: 1px solid red"  @enderror />
        @error('life') <strong>{{ $message }}</strong> @enderror


        <br>
        <div class="col-4 col-12-small">
            <input type="radio" id="demo-priority-low" name="genre" value="1" {{ old('genre') == 1 || $pokemon->genre == 1 ? 'checked' : '' }}> 
            <label for="demo-priority-low">Female</label>
        </div>
        <div class="col-4 col-12-small">
            <input type="radio" id="demo-priority-normal" name="genre" value="0" {{ old('genre') == 0 || $pokemon->genre == 0 ? 'checked' : '' }}>
            <label for="demo-priority-normal">Male</label>
        </div>
        @error('genre') <strong>{{ $message }}</strong> @enderror


        <br><input type="text" name="captured_at" placeholder="Capture date" value="{{ old('captured_at') ?? $pokemon->captured_at }}" 
        @error('captured_at') style="border: 1px solid red" @enderror/>
        @error('captured_at') <strong>{{ $message }}</strong> @enderror

        <br><input type="text" name="level" placeholder="Level" value="{{ old('level') ?? $pokemon->level }}"/>
        <br><div class="col-6 col-12-small">
            <input type="checkbox" id="demo-copy" name="is_shiny" {{ old('is_shiny') == 'on' || $pokemon->is_shiny ? 'checked' : '' }}>
            <label for="demo-copy">Shiny</label>
        </div>
        <button>Update</button>
    </form>
@endsection