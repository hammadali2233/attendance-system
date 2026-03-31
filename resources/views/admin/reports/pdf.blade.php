<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #2c3e50; color: white; }
        .summary { margin-top: 20px; padding: 10px; background: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Attendance Report</h2>
    <p style="text-align:center;">Generated on {{ now()->format('d M Y') }}</p>

    <div class="summary">
        <strong>Total Present:</strong> {{ $totalPresent }} &nbsp;&nbsp;
        <strong>Total Absent:</strong> {{ $totalAbsent }} &nbsp;&nbsp;
        <strong>Total Leave:</strong> {{ $totalLeave }}
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th><th>Student</th><th>Date</th><th>Day</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $i => $record)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $record->user->name }}</td>
                <td>{{ $record->date }}</td>
                <td>{{ \Carbon\Carbon::parse($record->date)->format('l') }}</td>
                <td>{{ ucfirst($record->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>