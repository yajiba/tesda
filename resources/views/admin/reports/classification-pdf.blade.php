<!DOCTYPE html>
<html>
<head>
    <title>Classification of Learners Report</title>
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
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px;
            margin-bottom: 20px;
        }
        th, td { 
            border: 1px solid #ddd; 
            padding: 8px; 
            text-align: left;
            font-size: 10px;
        }
        th { 
            background-color: #f5f5f5; 
            font-weight: bold;
            text-align: center;
        }
        td:first-child {
            text-align: left;
        }
        .text-center { 
            text-align: center; 
        }
        tfoot tr {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        tfoot td {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Classification of Learners Report</h1>
        <p>Period: {{ \Carbon\Carbon::parse($data['from_date'])->format('F d, Y') }} to {{ \Carbon\Carbon::parse($data['to_date'])->format('F d, Y') }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Classification</th>
                <th class="text-center">Male</th>
                <th class="text-center">Female</th>
                <th class="text-center">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['classifications'] as $classification)
            @php
                $maleCount = $data['male'][$classification] ?? 0;
                $femaleCount = $data['female'][$classification] ?? 0;
                $total = $maleCount + $femaleCount;
            @endphp
            <tr>
                <td>{{ $classification }}</td>
                <td class="text-center">{{ $maleCount }}</td>
                <td class="text-center">{{ $femaleCount }}</td>
                <td class="text-center"><strong>{{ $total }}</strong></td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>Total</td>
                <td class="text-center">{{ array_sum($data['male']) }}</td>
                <td class="text-center">{{ array_sum($data['female']) }}</td>
                <td class="text-center">{{ array_sum($data['male']) + array_sum($data['female']) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>

