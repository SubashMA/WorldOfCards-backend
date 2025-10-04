<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Score Leaderboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Leaderboard</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Time (s)</th>
                <th>Mode</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @if ($scores->isEmpty())
                <tr><td colspan="5">No scores available.</td></tr>
            @else
                @foreach ($scores as $score)
                    <tr>
                        <td>{{ $score->id }}</td>
                        <td>{{ $score->name }}</td>
                        <td>{{ $score->time }}</td>
                        <td>{{ $score->mode }}</td>
                        <td>{{ $score->created_at }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</body>
</html>