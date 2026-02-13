@extends('layouts.app')

@section('content')
<h1>Modifier Participant</h1>

<form action="{{ route('participants.update', $participant->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="first_name" value="{{ old('first_name', $participant->first_name) }}">
    @error('first_name') <div style="color:red">{{ $message }}</div> @enderror

    <input type="text" name="last_name" value="{{ old('last_name', $participant->last_name) }}">
    @error('last_name') <div style="color:red">{{ $message }}</div> @enderror

    <input type="email" name="email" value="{{ old('email', $participant->email) }}">
    @error('email') <div style="color:red">{{ $message }}</div> @enderror

    <input type="text" name="phone" value="{{ old('phone', $participant->phone) }}">
    @error('phone') <div style="color:red">{{ $message }}</div> @enderror

    <button type="submit">Modifier</button>
</form>
@endsection
