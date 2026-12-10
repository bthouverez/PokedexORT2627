@extends('layouts.layout')


@section('title', $type->name)

@section('content')

    <h1>{{ $type->label }}</h1>


    <div class="grid gap-4 grid-cols-5 text-center">
        @foreach($type->pokedex as $pok)
            <div class="border rounded p-4">
            {{ $pok->name }} 
        </div>
        @endforeach
    </div>


@endsection