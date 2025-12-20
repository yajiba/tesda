<!DOCTYPE html>
<html>
<head>
    <title>Requested Documents Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page {
            margin: 1.5cm;
            @bottom-right {
                content: "Page " counter(page) " of " counter(pages);
                font-size: 9px;
                color: #666;
            }
        }
        body { 
            font-family: 'Arial', 'Helvetica', sans-serif; 
            font-size: 11px; 
            color: #333;
            line-height: 1.5;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            padding: 20px 0;
            border-bottom: 3px solid #2c3e50;
            background: linear-gradient(to bottom, #f8f9fa, #ffffff);
        }
        .header h1 { 
            font-size: 24px; 
            font-weight: bold; 
            margin-bottom: 10px;
            color: #2c3e50;
            letter-spacing: 1px;
        }
        .header .subtitle {
            font-size: 12px;
            color: #555;
            margin-bottom: 5px;
        }
        .header p { 
            font-size: 10px; 
            margin: 4px 0;
            color: #666;
        }
        .summary { 
            margin: 25px 0 30px 0; 
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .summary h3 {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .summary-container {
            display: table;
            width: 100%;
            margin-bottom: 10px;
            border-spacing: 10px;
        }
        .summary-box { 
            display: table-cell;
            width: 50%;
            padding: 15px;
            vertical-align: top;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
        }
        .summary-box h4 {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3498db;
            color: #2c3e50;
        }
        .summary-box p {
            font-size: 11px;
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dotted #e0e0e0;
        }
        .summary-box p:last-of-type {
            border-bottom: none;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 2px solid #2c3e50;
        }
        .summary-box strong {
            font-weight: bold;
            color: #2c3e50;
        }
        .summary-box span:first-child {
            color: #555;
        }
        .summary-box span:last-child {
            color: #2c3e50;
            font-weight: 600;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        th, td { 
            border: 1px solid #dee2e6; 
            padding: 10px 8px; 
            text-align: left;
            font-size: 10px;
        }
        th { 
            background: linear-gradient(to bottom, #34495e, #2c3e50);
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 9px;
            letter-spacing: 0.5px;
            padding: 12px 8px;
        }
        td {
            text-align: left;
            background-color: #ffffff;
        }
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tbody tr:hover {
            background-color: #e8f4f8;
        }
        td:first-child {
            text-align: center;
            font-weight: 600;
            color: #555;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-claimed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-approved {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        .status-disapproved {
            background-color: #f8d7da;
            color: #721c24;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin: 30px 0 15px 0;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3498db;
        }
        .page-break { 
            page-break-after: always; 
        }
        .text-center { 
            text-align: center; 
        }
        .no-data {
            padding: 20px;
            text-align: center;
            color: #999;
            font-style: italic;
        }
        .footer-note {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Requested Documents Report</h1>
        <div class="subtitle">Diploma, TOR, Dismissal - Separated by Gender</div>
        <p>Period: {{ \Carbon\Carbon::parse($data['from_date'])->format('F d, Y') }} to {{ \Carbon\Carbon::parse($data['to_date'])->format('F d, Y') }}</p>
        <p>Generated on: {{ date('F d, Y') }} at {{ date('h:i A') }}</p>
    </div>

    <!-- Summary Statistics -->
    <div class="summary">
        <h3>Summary Statistics</h3>
        <div class="summary-container">
            <div class="summary-box">
                <h4>Male</h4>
                <p><span>Claimed:</span> <span>{{ $data['male']['released'] }}</span></p>
                <p><span>Approved:</span> <span>{{ $data['male']['unreleased'] }}</span></p>
                <p><span>Pending:</span> <span>{{ $data['male']['pending'] }}</span></p>
                <p><span>Disapproved:</span> <span>{{ $data['male']['disapproved'] }}</span></p>
                <p><strong><span>Total:</span> <span>{{ $data['male']['total'] }}</span></strong></p>
            </div>
            <div class="summary-box">
                <h4>Female</h4>
                <p><span>Claimed:</span> <span>{{ $data['female']['released'] }}</span></p>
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
                        <span class="status-badge status-claimed">Claimed</span>
                    @elseif($doc->status == 2)
                        <span class="status-badge status-approved">Approved</span>
                    @elseif($doc->status == 1)
                        <span class="status-badge status-pending">Pending</span>
                    @else
                        <span class="status-badge status-disapproved">Disapproved</span>
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="no-data">No records found</td>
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
                        <span class="status-badge status-claimed">Claimed</span>
                    @elseif($doc->status == 2)
                        <span class="status-badge status-approved">Approved</span>
                    @elseif($doc->status == 1)
                        <span class="status-badge status-pending">Pending</span>
                    @else
                        <span class="status-badge status-disapproved">Disapproved</span>
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($doc->created_at)->format('M d, Y') }}</td>
                <td>{{ $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="no-data">No records found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer-note">
        <p>This is an official document generated by the system. For inquiries, please contact the administration office.</p>
    </div>
</body>
</html>

