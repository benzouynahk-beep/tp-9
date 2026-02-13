





@extends('layouts.app')

@section('content')

<form action="{{ route('events.index') }}" method="GET">
    <input type="text" name="search" placeholder="Rechercher un evenement..." value="{{ request('search') }}">
    <button type="submit">Rechercher</button>
</form>
    <h1>Liste des evenements</h1>
   





<a href="{{ route('events.create') }}">Creer un nouvel Event</a>

<table>
    <thead>
        <tr>
            <th>Title</th>
            <th>Date</th>
            <th>Location</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($events as $event)
        <tr>
            <td>{{ $event->title }}</td>
            <td>{{ $event->date }}</td>
            <td>{{ $event->location }}</td>
            <td>
                <a href="{{ route('events.show', $event->id) }}">Voir</a>
                <a href="{{ route('events.edit', $event->id) }}">Modifier</a>
                <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $events->links() }}
@endsection
