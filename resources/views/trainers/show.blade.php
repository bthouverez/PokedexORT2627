@extends('layouts.layout')


@section('title', $trainer->name)

@section('content')

    <h1>{{ $trainer->name }}</h1>
    <img src="{{ $trainer->image }}" class="float-right">
    <ul id="show">
        <li>id : {{ $trainer->id }}</li>
        <li>genre : {{ $trainer->genre ? 'female' : 'male' }}</li>
        <li>level : {{ $trainer->level }}</li>
    </ul>

    <div class="grid gap-4 grid-cols-5 text-center">
        @foreach($trainer->pokemons as $pok)
            <div class="border rounded p-4">
            {{ $pok->pokedex->name }} ({{ $pok->level }})
            <img src="{{ $pok->image }}" alt="pokemon" width="100" class="m-auto">
        </div>
        @endforeach
    </div>



    <br><br>
    <a class="px-4 py-2 bg-yellow-600 rounded text-white" href="/trainers/{{ $trainer->id}}/edit">Edit</a>
    <form action="/trainers/{{ $trainer->id }}" method="post">
        @method('delete')
        <button class="px-4 py-2 bg-red-600 rounded text-white">Delete</button>
    </form>

@endsection