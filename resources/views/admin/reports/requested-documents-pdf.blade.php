<!DOCTYPE html>
<html>
<head>
    <title>Requested Documents Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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
            width: 50%;
            padding: 12px;
            vertical-align: top;
        }
        .summary-box h4 {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .summary-box p {
            font-size: 10px;
            margin: 4px 0;
            display: flex;
            justify-content: space-between;
        }
        .summary-box strong {
            font-weight: bold;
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
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 10px 0;
        }
        .page-break { 
            page-break-after: always; 
        }
        .text-center { 
            text-align: center; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Requested Documents Report</h1>
        <p>Period: {{ \Carbon\Carbon::parse($data['from_date'])->format('F d, Y') }} to {{ \Carbon\Carbon::parse($data['to_date'])->format('F d, Y') }}</p>
        <p>Generated on: {{ date('F d, Y') }}</p>
    </div>

    <!-- Summary Statistics -->
    <div class="summary">
        <h3>Summary Statistics</h3>
        <div class="summary-container">
            <div class="summary-box">
                <h4>Male</h4>
                <p><span>Released:</span> <span>{{ $data['male']['released'] }}</span></p>
                <p><span>Approved:</span> <span>{{ $data['male']['unreleased'] }}</span></p>
                <p><span>Pending:</span> <span>{{ $data['male']['pending'] }}</span></p>
                <p><span>Disapproved:</span> <span>{{ $data['male']['disapproved'] }}</span></p>
                <p><strong><span>Total:</span> <span>{{ $data['male']['total'] }}</span></strong></p>
            </div>
            <div class="summary-box">
                <h4>Female</h4>
                <p><span>Released:</span> <span>{{ $data['female']['released'] }}</span></p>
                <p><span>Approved:</span> <span>{{ $data['female']['unreleased'] }}</span></p>
                <p><span>Pending:</span> <span>{{ $data['female']['pending'] }}</span></p>
                <p><span>Disapproved:</span> <span>{{ $data['female']['disapproved'] }}</span></p>
                <p><strong><span>Total:</span> <span>{{ $data['female']['total'] }}</span></strong></p>
            </div>
        </div>
    </div>

    <!-- Male Section -->
    <div class="section-title">Male</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Document Type</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Date Requested</th>
                <th>Date Claimed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['male']['details'] as $index => $doc)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $doc->student_name }}</td>
                <td>{{ $doc->doc_type }}</td>
                <td>{{ $doc->purpose }}</td>
                <td>
                    @if($doc->status == 3)
                        Released
                    @elseif($doc->status == 2)
                        Approved
                    @elseif($doc->status == 1)
                        Pending
                    @else
                        Disapproved
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="page-break"></div>

    <!-- Female Section -->
    <div class="section-title">Female</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Document Type</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Date Requested</th>
                <th>Date Claimed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['female']['details'] as $index => $doc)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $doc->student_name }}</td>
                <td>{{ $doc->doc_type }}</td>
                <td>{{ $doc->purpose }}</td>
                <td>
                    @if($doc->status == 3)
                        Released
                    @elseif($doc->status == 2)
                        Approved
                    @elseif($doc->status == 1)
                        Pending
                    @else
                        Disapproved
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

