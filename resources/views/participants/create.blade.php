@extends('layouts.app')

@section('content')
<h1>Ajouter Participant</h1>

<form action="{{ route('participants.store') }}" method="POST">
    @csrf
    <input type="text" name="first_name" placeholder="Prénom" value="{{ old('first_name') }}">
    @error('first_name') <div style="color:red">{{ $message }}</div> @enderror

    <input type="text" name="last_name" placeholder="Nom" value="{{ old('last_name') }}">
    @error('last_name') <div style="color:red">{{ $message }}</div> @enderror

    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    @error('email') <div style="color:red">{{ $message }}</div> @enderror

    <input type="text" name="phone" placeholder="Téléphone" value="{{ old('phone') }}">
    @error('phone') <div style="color:red">{{ $message }}</div> @enderror

    <button type="submit">Ajouter</button>
</form>
@endsection
