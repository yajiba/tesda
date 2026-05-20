<!DOCTYPE html>
<html>
<head>
    <title>Trainer Schedules Report</title>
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
        <h1>Trainer Schedules Report</h1>
        <p>Semester: {{ $semester }} | School Year: {{ $sy }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Trainer Name</th>
                <th>Subject Code</th>
                <th>Subject Description</th>
                <th>Section</th>
            </tr>
        </thead>
        <tbody>
            @foreach($schedules as $index => $schedule)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $schedule->trainer_name }}</td>
                <td>{{ $schedule->subj_code }}</td>
                <td>{{ $schedule->subj_description }}</td>
                <td>{{ $schedule->section ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center;">
        <p>Total Schedules: {{ count($schedules) }}</p>
    </div>
</body>
</html>
