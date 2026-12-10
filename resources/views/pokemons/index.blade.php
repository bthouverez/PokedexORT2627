@extends('layouts.layout-hyperspace')

@section('title', 'All pokemons')

@section('content')
	<table class="w-full">
		<tr>
			<th>Name</th>
			<th>Capture date</th>
			<th>Shiny</th>
			<th>Trainer</th>
			<th>Image</th>
		</tr>
		@foreach($pokemons as $pokemon)

			<tr class="align-middle">
				<td>
					<a href="/pokemons/{{ $pokemon->id }}">
						{{ $pokemon->pokedex->name }}
					</a>
				</td>
				<td>{{ Carbon\Carbon::createFromTimeString($pokemon->captured_at)->format('d M Y')}}</td>
				<td>{{ $pokemon->is_shiny ? '✨' : '' }}</td>
				<td>
					@if($pokemon->trainer)
						<a href="/trainers/{{ $pokemon->trainer?->id }}">
							{{ $pokemon->trainer?->name }}
						</a>
					@else
						Wild
					@endif
				</td>
				<td><img width="150" src="{{ $pokemon->image }}" alt="Image {{ $pokemon->name}}"></td>

			</tr>

		@endforeach
	</table>

	{{ $pokemons->links() }}
@endsection	