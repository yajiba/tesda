<!DOCTYPE html>
<html>
<head>
    <title>Trainers Report</title>
    <style>
        @page {
            margin: 1.5cm;
        }
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        .header p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Trainers Report</h1>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Trainer ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trainers as $index => $trainer)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $trainer->id }}</td>
                <td>{{ $trainer->fname }} {{ $trainer->mname }} {{ $trainer->lname }}</td>
                <td>{{ $trainer->email }}</td>
                <td>{{ $trainer->contact ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center;">
        <p>Total Trainers: {{ count($trainers) }}</p>
    </div>
</body>
</html>
