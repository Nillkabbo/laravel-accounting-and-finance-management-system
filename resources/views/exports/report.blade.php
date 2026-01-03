<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>{{ $title ?? 'Report Export' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #dedede;
            text-align: left;
        }
        th {
            background: #f5f5f5;
        }
    </style>
</head>
<body>
    <h1>{{ $title ?? 'Report Export' }}</h1>

    @if (!empty($filters))
        <p><strong>Filters:</strong></p>
        <ul>
            @foreach($filters as $key => $value)
                <li>{{ $key }}: {{ $value }}</li>
            @endforeach
        </ul>
    @endif

    <table>
        <thead>
            <tr>
                <th>Section</th>
                <th>Payload</th>
            </tr>
        </thead>
        <tbody>
        @foreach($rows as $row)
            <tr>
                <td>{{ $row['section'] }}</td>
                <td><pre style="margin:0;">{{ $row['payload'] }}</pre></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
