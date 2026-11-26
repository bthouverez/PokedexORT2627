@extends('layouts.layout')

@section('title', 'All trainers')


@section('content')
    <table class="table-auto w-full text-left">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Genre</th>
            <th>Level</th>
            {{-- <th>Image</th> --}}
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        @forelse($trainers as $trainer)

            <tr>
                <td>{{ $trainer->id }}</td>
                <td>
                    <a class="text-blue-500 hover:cursor-pointer" href="/trainers/{{ $trainer->id }}">
                        {{ $trainer->name }}
                    </a>
                </td>
                <td>{{ $trainer->genre ? 'Female' : 'Male' }}</td>
                <td>{{ $trainer->level }}</td>
                {{-- <td><img width="100" src="{{ $trainer->image }}" alt="Image {{ $trainer->name}}"></td> --}}
                <td><a  class="text-blue-500 hover:cursor-pointer" href="/trainers/{{ $trainer->id}}/edit">Edit</a></td>
                <td>
                    <form action="/trainers/{{ $trainer->id }}" method="post">
                        @method('delete')
                        <button>Delete</button>
                    </form>
                </td>

            </tr>

        @empty
           <tr><td> No trainers registered</td></tr>
        @endforelse
    </table>
@endsection