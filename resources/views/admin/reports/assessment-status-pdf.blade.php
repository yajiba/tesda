<!DOCTYPE html>
<html>
<head>
    <title>Assessment Status Report</title>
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
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 10px 0;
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
            text-align: left;
        }
        .text-center { 
            text-align: center; 
        }
        .page-break { 
            page-break-after: always; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Assessment Status Report</h1>
        <p>Period: {{ \Carbon\Carbon::parse($data['from_date'])->format('F d, Y') }} to {{ \Carbon\Carbon::parse($data['to_date'])->format('F d, Y') }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <!-- Summary Table -->
    <div class="section-title">Summary by Assessment Status</div>
    <table>
        <thead>
            <tr>
                <th>Assessment Status</th>
                <th class="text-center">Male</th>
                <th class="text-center">Female</th>
                <th class="text-center">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Assessed</strong></td>
                <td class="text-center">{{ $data['assessed']['male'] }}</td>
                <td class="text-center">{{ $data['assessed']['female'] }}</td>
                <td class="text-center"><strong>{{ $data['assessed']['total'] }}</strong></td>
            </tr>
            <tr>
                <td><strong>Ongoing</strong></td>
                <td class="text-center">{{ $data['ongoing']['male'] }}</td>
                <td class="text-center">{{ $data['ongoing']['female'] }}</td>
                <td class="text-center"><strong>{{ $data['ongoing']['total'] }}</strong></td>
            </tr>
            <tr>
                <td><strong>Completed</strong></td>
                <td class="text-center">{{ $data['completed']['male'] }}</td>
                <td class="text-center">{{ $data['completed']['female'] }}</td>
                <td class="text-center"><strong>{{ $data['completed']['total'] }}</strong></td>
            </tr>
            <tr style="background-color: #f5f5f5;">
                <td><strong>TOTAL</strong></td>
                <td class="text-center"><strong>{{ $data['assessed']['male'] + $data['ongoing']['male'] + $data['completed']['male'] }}</strong></td>
                <td class="text-center"><strong>{{ $data['assessed']['female'] + $data['ongoing']['female'] + $data['completed']['female'] }}</strong></td>
                <td class="text-center"><strong>{{ $data['assessed']['total'] + $data['ongoing']['total'] + $data['completed']['total'] }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Assessed Students -->
    <div class="page-break"></div>
    <div class="section-title">Assessed Students</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Gender</th>
                <th>Qualification</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['assessed']['details'] as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->gender ?? 'N/A' }}</td>
                <td>{{ $student->qual_description }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ongoing Students -->
    <div class="page-break"></div>
    <div class="section-title">Ongoing Assessment Students</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Gender</th>
                <th>Qualification</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['ongoing']['details'] as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->gender ?? 'N/A' }}</td>
                <td>{{ $student->qual_description }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Completed Students -->
    <div class="page-break"></div>
    <div class="section-title">Completed Assessment Students</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Gender</th>
                <th>Qualification</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['completed']['details'] as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->student_name }}</td>
                <td>{{ $student->gender ?? 'N/A' }}</td>
                <td>{{ $student->qual_description }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

