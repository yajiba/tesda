<!DOCTYPE html>
<html>
<head>
    <title>Total Assessed Students Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page {
            margin: 1.5cm;
        }
        body { 
            font-family: 'Arial', 'Helvetica', sans-serif; 
            font-size: 11px; 
            color: #000;
            line-height: 1.4;
        }
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            padding-bottom: 15px;
            border-bottom: 2px solid #000;
        }
        .header h1 { 
            font-size: 20px; 
            font-weight: bold; 
            margin-bottom: 8px;
            color: #000;
        }
        .header p { 
            font-size: 10px; 
            margin: 3px 0;
            color: #333;
        }
        .summary { 
            margin: 20px 0 25px 0; 
        }
        .summary h3 {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }
        .summary-container {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-box { 
            display: table-cell;
            width: 33.33%;
            padding: 12px;
            vertical-align: top;
            text-align: center;
        }
        .summary-box h4 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .summary-box p {
            font-size: 14px;
            margin: 4px 0;
        }
        .summary-box strong {
            font-weight: bold;
            font-size: 16px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
            margin-bottom: 20px;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 6px 8px; 
            text-align: left;
            font-size: 10px;
        }
        th { 
            background-color: #f5f5f5; 
            font-weight: bold;
            text-align: center;
        }
        td {
            text-align: left;
        }
        td:first-child {
            text-align: center;
        }
        .text-center { 
            text-align: center; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Total Assessed Students Report</h1>
        <p>Period: {{ \Carbon\Carbon::parse($data['from_date'])->format('F d, Y') }} to {{ \Carbon\Carbon::parse($data['to_date'])->format('F d, Y') }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <!-- Summary Statistics -->
    <div class="summary">
        <h3>Summary Statistics</h3>
        <div class="summary-container">
            <div class="summary-box">
                <h4>Male</h4>
                <p><strong>{{ $data['male'] }}</strong></p>
            </div>
            <div class="summary-box">
                <h4>Female</h4>
                <p><strong>{{ $data['female'] }}</strong></p>
            </div>
            <div class="summary-box">
                <h4>Total</h4>
                <p><strong>{{ $data['total'] }}</strong></p>
            </div>
        </div>
    </div>

    <!-- Assessed Students Table -->
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Gender</th>
                <th>Qualification</th>
                <th>Assessment Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['details'] as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->gender ?? 'N/A' }}</td>
                <td>{{ $student->qual_description }}</td>
                <td>{{ \Carbon\Carbon::parse($student->assessment_date)->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

