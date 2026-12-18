<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8"><title>{{ $title }}</title>
<style>
@page { size: A4 landscape; margin: 12mm; }
body { font: 10px 'DejaVu Sans', sans-serif; color: #0B2D50; }
h1 { font-size: 17px; margin: 5px 0; }
img { float:left; margin-right:12px; }
table { width:100%; border-collapse:collapse; table-layout:fixed; font-size:9px; }
thead { display: table-header-group; }
tr { page-break-inside:avoid; }
th,td { text-align:left; padding:4px; word-wrap:break-word; border:1px solid #CBD5E1; }
th { background:#F8FAFC; }
@media print { button { display:none; } }
</style>
</head>
<body>
@if($preview)<button type="button" onclick="window.print()">Print report</button>@endif
@php($logo = $appSettings['app_logo'] ?? '')
@if($logo)<img height="56" alt="" src="{{ str_starts_with($logo,'data:image') ? $logo : 'data:image/png;base64,'.$logo }}">@endif
<strong>Davao Oriental Polytechnic Institute</strong>
<h1>{{ $title }}</h1>
<p>{{ $scopeLabel }} · Generated {{ $generated }}</p>
<p>{{ $description }}</p>
<table>
    <thead><tr>@foreach($headings as $label)<th>{{ $label }}</th>@endforeach</tr></thead>
    <tbody>
        @forelse($rows as $row)
            <tr>@foreach($columns as $key)<td>{{ filled($row->$key) ? $row->$key : 'N/A' }}</td>@endforeach</tr>
        @empty
            <tr><td colspan="{{ count($columns) }}">No matching records</td></tr>
        @endforelse
    </tbody>
</table>
<p>@foreach($summary as $key=>$value) {{ App\Services\Reporting\ReportScope::title($key) }} {{ $value }} @if(!$loop->last) · @endif @endforeach</p>
<p>Prepared by {{ $author }} &nbsp; &nbsp; Approved by _______________________</p>
<footer>DOPI-SIMS · Student Information Management System</footer>
</body></html>
