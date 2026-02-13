@extends('layouts.app')

@section('content')
<h1>Ajouter Speaker</h1>

<form action="{{ route('speakers.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Nom" value="{{ old('name') }}">
    @error('name') <div style="color:red">{{ $message }}</div> @enderror

    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    @error('email') <div style="color:red">{{ $message }}</div> @enderror

    <textarea name="bio" placeholder="Bio">{{ old('bio') }}</textarea>
    @error('bio') <div style="color:red">{{ $message }}</div> @enderror

    <button type="submit">Ajouter</button>
</form>
@endsection
