<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Statistics Report</title>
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
        .stat-box { background-color: #f9f9f9; padding: 15px; margin: 10px 0; border-left: 4px solid #007bff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Statistics Report</h1>
        <p>Semester: {{ $stats['semester'] }} | School Year: {{ $stats['school_year'] }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <div class="stat-box">
        <h3>Key Statistics</h3>
        <table>
            <tr>
                <th>Metric</th>
                <th>Value</th>
            </tr>
            <tr>
                <td>Total Students</td>
                <td>{{ number_format($stats['total_students']) }}</td>
            </tr>
            <tr>
                <td>Active Trainers</td>
                <td>{{ number_format($stats['active_trainers']) }}</td>
            </tr>
            <tr>
                <td>Active Assessors</td>
                <td>{{ number_format($stats['active_assessors']) }}</td>
            </tr>
            <tr>
                <td>Current Enrollments</td>
                <td>{{ number_format($stats['current_enrollments']) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
