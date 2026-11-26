@extends('layouts.layout')

@section('title', 'Update '.$trainer->name)

@section('content')

<form method="post" action="/trainers/{{ $trainer->id }}" class="flex flex-col w-1/2 m-auto gap-4">
    @method('patch')


    <input type="text" name="name" placeholder="Name"
    class="border border-2 border-black rounded" 
    value="{{ old('name') ?? $trainer->name }}">
    @error('name') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <select type="select" name="genre" class="border border-2 rounded">
        <option>Select option ...</option>
        <option value="0" {{ ($trainer->genre == "0" OR old('genre') == "0") ? 'selected' : '' }}>Male</option>
        <option value="1" {{ ($trainer->genre == "1" OR old('genre') == "1") ? 'selected' : '' }}>Female</option>
    </select>
    @error('genre') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <input class="border border-2 rounded" type="number" name="level" placeholder="Level"  value="{{ old('level') ?? $trainer->level }}">
    @error('level') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <input class="border border-2 rounded" type="text" name="image" placeholder="Image URL"  
    value="{{ old('image') ?? $trainer->image }}">
    @error('image') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <button class="bg-orange-800 px-6 py-4 rounded text-white hover:bg-orange-600 hover:cursor-pointer">Update</button>
</form>
@endsection