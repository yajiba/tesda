<!DOCTYPE html>
<html>
<head>
    <title>Enrollee by Qualification Type Report</title>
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
        <h1>Enrollee by Qualification Type Report</h1>
        <p>Period: {{ \Carbon\Carbon::parse($data['from_date'])->format('F d, Y') }} to {{ \Carbon\Carbon::parse($data['to_date'])->format('F d, Y') }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <!-- Summary Table by Category -->
    <div class="section-title">Summary by Qualification Type</div>
    <table>
        <thead>
            <tr>
                <th>Qualification Type</th>
                <th class="text-center">Male</th>
                <th class="text-center">Female</th>
                <th class="text-center">Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalMale = 0;
                $totalFemale = 0;
                $grandTotal = 0;
            @endphp
            @foreach($data['categories'] as $category => $categoryData)
            @php
                $totalMale += $categoryData['male'];
                $totalFemale += $categoryData['female'];
                $grandTotal += $categoryData['total'];
            @endphp
            <tr>
                <td><strong>{{ $category ?: 'Not Specified' }}</strong></td>
                <td class="text-center">{{ $categoryData['male'] }}</td>
                <td class="text-center">{{ $categoryData['female'] }}</td>
                <td class="text-center"><strong>{{ $categoryData['total'] }}</strong></td>
            </tr>
            @endforeach
            <tr style="background-color: #f5f5f5;">
                <td><strong>TOTAL</strong></td>
                <td class="text-center"><strong>{{ $totalMale }}</strong></td>
                <td class="text-center"><strong>{{ $totalFemale }}</strong></td>
                <td class="text-center"><strong>{{ $grandTotal }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Detailed Tables by Category -->
    @foreach($data['categories'] as $category => $categoryData)
    <div class="page-break"></div>
    <div class="section-title">{{ $category ?: 'Not Specified' }}</div>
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
            @forelse($categoryData['details']->unique('user_id') as $index => $enrollee)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $enrollee->student_name }}</td>
                <td>{{ $enrollee->gender ?? 'N/A' }}</td>
                <td>{{ $enrollee->qual_description }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @endforeach
</body>
</html>

