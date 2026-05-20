<!DOCTYPE html>
<html>
<head>
    <title>Completion Rate Report</title>
    <style>
        @page {
            margin: 1.5cm;
        }
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        .header p { margin: 5px 0; }
        .stat-box { background-color: #f9f9f9; padding: 15px; margin: 10px 0; border-left: 4px solid #28a745; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Completion Rate Report</h1>
        <p>Semester: {{ $data['semester'] }} | School Year: {{ $data['school_year'] }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <div class="stat-box">
        <h3>Completion Statistics</h3>
        <table>
            <tr>
                <th>Metric</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>Total Enrollments</td>
                <td>{{ number_format($data['total']) }}</td>
            </tr>
            <tr>
                <td>Completed</td>
                <td>{{ number_format($data['completed']) }}</td>
            </tr>
            <tr>
                <td>Pending</td>
                <td>{{ number_format($data['pending']) }}</td>
            </tr>
            <tr>
                <td><strong>Completion Rate</strong></td>
                <td><strong>{{ number_format($data['completion_rate'], 2) }}%</strong></td>
            </tr>
        </table>
    </div>
</body>
</html>
