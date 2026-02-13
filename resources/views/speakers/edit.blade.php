@extends('layouts.app')

@section('content')
<h1>Modifier Speaker</h1>

<form action="{{ route('speakers.update', $speaker->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ old('name', $speaker->name) }}">
    @error('name') <div style="color:red">{{ $message }}</div> @enderror

    <input type="email" name="email" value="{{ old('email', $speaker->email) }}">
    @error('email') <div style="color:red">{{ $message }}</div> @enderror

    <textarea name="bio">{{ old('bio', $speaker->bio) }}</textarea>
    @error('bio') <div style="color:red">{{ $message }}</div> @enderror

    <button type="submit">Modifier</button>
</form>
@endsection
