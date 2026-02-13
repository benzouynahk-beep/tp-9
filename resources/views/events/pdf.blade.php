<!DOCTYPE html>
<html>
<head>
    <title>{{ $event->title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        h2 { margin-top: 30px; }
    </style>
</head>
<body>
    <h1>{{ $event->title }}</h1>
    <p><strong>Date:</strong> {{ $event->date }}</p>
    <p><strong>Location:</strong> {{ $event->location }}</p>
    <p><strong>Description:</strong> {{ $event->description }}</p>

    <h2>Speakers</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Topic</th>
            </tr>
        </thead>
        <tbody>
            @foreach($event->speakers as $speaker)
            <tr>
                <td>{{ $speaker->name }}</td>
                <td>{{ $speaker->email }}</td>
                <td>{{ $speaker->pivot->topic ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Participants</h2>
    <table>
        <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
            </tr>
        </thead>
        <tbody>
            @foreach($event->participants as $participant)
            <tr>
                <td>{{ $participant->first_name }}</td>
                <td>{{ $participant->last_name }}</td>
                <td>{{ $participant->email }}</td>
                <td>{{ $participant->phone }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
