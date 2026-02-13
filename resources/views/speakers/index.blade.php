@extends('layouts.app')

@section('content')
<h1>Liste des Speakers</h1>
<a href="{{ route('speakers.create') }}">Ajouter Speaker</a>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Bio</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($speakers as $speaker)
        <tr>
            <td>{{ $speaker->name }}</td>
            <td>{{ $speaker->email }}</td>
            <td>{{ $speaker->bio }}</td>
            <td>
                <a href="{{ route('speakers.edit', $speaker->id) }}">Modifier</a>
                <form action="{{ route('speakers.destroy', $speaker->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $speakers->links() }}
@endsection
