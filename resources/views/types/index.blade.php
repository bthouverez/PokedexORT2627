@extends('layouts.layout')

@section('title', 'All types')


@section('content')
    <table class="table-auto w-full text-left">
        <tr>
            <th>ID</th>
            <th>Label</th>
        </tr>
        @forelse($types as $type)

            <tr>
                <td>{{ $type->id }}</td>
                <td>
                    <a class="text-blue-500 hover:cursor-pointer" href="/types/{{ $type->id }}">
                        {{ $type->label }}
                    </a>
                </td>
            </tr>

        @empty
           <tr><td> No types registered</td></tr>
        @endforelse
    </table>
@endsection