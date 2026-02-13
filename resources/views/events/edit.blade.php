@extends('layouts.app')

@section('content')
<h1>Modifier Event</h1>

<form action="{{ route('events.update', $event->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ old('title', $event->title) }}">
    @error('title') <div style="color:red">{{ $message }}</div> @enderror

    <textarea name="description">{{ old('description', $event->description) }}</textarea>
    @error('description') <div style="color:red">{{ $message }}</div> @enderror

    <input type="date" name="date" value="{{ old('date', $event->date) }}">
    @error('date') <div style="color:red">{{ $message }}</div> @enderror

    <input type="text" name="location" value="{{ old('location', $event->location) }}">
    @error('location') <div style="color:red">{{ $message }}</div> @enderror
<label>Speakers:</label>
<select name="speakers[]" multiple>
    @foreach($speakers as $speaker)
        <option value="{{ $speaker->id }}" 
            {{ in_array($speaker->id, old('speakers', $event->speakers->pluck('id')->toArray())) ? 'selected' : '' }}>
            {{ $speaker->name }}
        </option>
    @endforeach
</select>


    <button type="submit">Modifier</button>
</form>
@endsection
