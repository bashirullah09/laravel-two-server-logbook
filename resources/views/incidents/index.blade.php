<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Incident Logbook</title>
</head>
<body>
    <h1>Incident & Deployment Logbook</h1>
    <p>Deployed automatically via GitHub Actions.</p>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('incidents.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Incident or deploy note" required>
        <select name="severity">
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>
        <input type="text" name="environment" value="production" required>
        <input type="text" name="notes" placeholder="Optional details">
        <button type="submit">Save</button>
    </form>

    <ul>
        @forelse ($incidents as $item)
            <li><strong>[{{ strtoupper($item->severity) }}]</strong> ({{ $item->environment }}) {{ $item->title }} — {{ $item->notes }}</li>
        @empty
            <li>No records yet.</li>
        @endforelse
    </ul>
</body>
</html>
