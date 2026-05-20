<!DOCTYPE html>
<html>
<head>
    <title>Students Report</title>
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
        <h1>Students Report</h1>
        <p>Semester: {{ $semester }} | School Year: {{ $sy }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>ULI</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->uli ?? 'N/A' }}</td>
                <td>{{ $student->fname }} {{ $student->mname }} {{ $student->lname }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->contact ?? 'N/A' }}</td>
                <td>{{ $student->address ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: center;">
        <p>Total Students: {{ count($students) }}</p>
    </div>
</body>
</html>
