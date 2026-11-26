@extends('layouts.layout')

@section('title', 'Create trainer')

@section('content')

<form method="post" action="/trainers" class="flex flex-col w-1/2 m-auto gap-4">
    <input type="text" name="name" placeholder="Name"
    class="border border-2 border-black rounded" value="{{ old('name') }}">
    @error('name') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <select type="select" name="genre" class="border border-2 rounded">
        <option>Select option ...</option>
        <option value="0" {{ old('genre') == "0" ? 'selected' : '' }}>Male</option>
        <option value="1" {{ old('genre') == "1" ? 'selected' : '' }}>Female</option>
    </select>
    @error('genre') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <input class="border border-2 rounded" type="number" name="level" placeholder="Level"  value="{{ old('level') }}">
    @error('level') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <input class="border border-2 rounded" type="text" name="image" placeholder="Image URL"  value="{{ old('image') }}">
    @error('image') <span class="text-red-700 text-sm">{{$message}}</span> @enderror


    <button class="bg-green-800 px-6 py-4 rounded text-white hover:bg-green-600 hover:cursor-pointer">Create</button>
</form>
@endsection