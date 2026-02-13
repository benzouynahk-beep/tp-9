@extends('layouts.app')

@section('content')
<a href="{{ route('events.pdf', $event->id) }}" target="_blank">Generer PDF</a>

<h1>{{ $event->title }}</h1>
<p>{{ $event->description }}</p>
<p>Date: {{ $event->date }}</p>
<p>Location: {{ $event->location }}</p>

<h3>Speakers</h3>
<ul>
    @foreach($event->speakers as $speaker)
        <li>{{ $speaker->name }} - {{ $speaker->pivot->topic ?? '' }}</li>
    @endforeach
</ul>

<h3>Participants</h3>
<ul>
    @foreach($event->participants as $participant)
        <li>{{ $participant->first_name }} {{ $participant->last_name }} ({{ $participant->email }})</li>
    @endforeach
</ul>

<a href="{{ route('events.index') }}">Retour</a>
@endsection
