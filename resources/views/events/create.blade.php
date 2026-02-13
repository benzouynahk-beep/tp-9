@extends('layouts.app')

@section('content')
<h1>Créer Event</h1>

<form action="{{ route('events.store') }}" method="POST">
    @csrf
    <input type="text" name="title" placeholder="Title" value="{{ old('title') }}">
    @error('title') <div style="color:red">{{ $message }}</div> @enderror

    <textarea name="description" placeholder="Description">{{ old('description') }}</textarea>
    @error('description') <div style="color:red">{{ $message }}</div> @enderror

    <input type="date" name="date" value="{{ old('date') }}">
    @error('date') <div style="color:red">{{ $message }}</div> @enderror

    <input type="text" name="location" placeholder="Location" value="{{ old('location') }}">
    @error('location') <div style="color:red">{{ $message }}</div> @enderror

<label>Speakers:</label>
<select name="speakers[]" multiple>
    @foreach($speakers as $speaker)
        <option value="{{ $speaker->id }}" {{ in_array($speaker->id, old('speakers', [])) ? 'selected' : '' }}>
            {{ $speaker->name }}
        </option>
    @endforeach
</select>
@error('speakers') <div style="color:red">{{ $message }}</div> @enderror


    <button type="submit">Créer</button>
</form>
@endsection
