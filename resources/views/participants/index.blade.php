@extends('layouts.app')

@section('content')
<h1>Liste des Participants</h1>
<a href="{{ route('participants.create') }}">Ajouter Participant</a>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($participants as $participant)
        <tr>
            <td>{{ $participant->first_name }} {{ $participant->last_name }}</td>
            <td>{{ $participant->email }}</td>
            <td>{{ $participant->phone }}</td>
            <td>
                <a href="{{ route('participants.edit', $participant->id) }}">Modifier</a>
                <form action="{{ route('participants.destroy', $participant->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $participants->links() }}
@endsection
