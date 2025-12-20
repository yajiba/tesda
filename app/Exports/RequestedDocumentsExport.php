<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class RequestedDocumentsExport implements WithMultipleSheets
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new RequestedDocumentsSummarySheet($this->data),
            new RequestedDocumentsMaleSheet($this->data),
            new RequestedDocumentsFemaleSheet($this->data),
        ];
    }
}

class RequestedDocumentsSummarySheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect([
            ['Male', 'Released', $this->data['male']['released']],
            ['Male', 'Approved', $this->data['male']['unreleased']],
            ['Male', 'Pending', $this->data['male']['pending']],
            ['Male', 'Disapproved', $this->data['male']['disapproved']],
            ['Male', 'Total', $this->data['male']['total']],
            ['Female', 'Released', $this->data['female']['released']],
            ['Female', 'Approved', $this->data['female']['unreleased']],
            ['Female', 'Pending', $this->data['female']['pending']],
            ['Female', 'Disapproved', $this->data['female']['disapproved']],
            ['Female', 'Total', $this->data['female']['total']],
        ]);
    }

    public function headings(): array
    {
        return [
            'Gender',
            'Status',
            'Count',
        ];
    }

    public function title(): string
    {
        return 'Summary';
    }
}

class RequestedDocumentsMaleSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['male']['details'])->map(function ($doc, $index) {
            return [
                $index + 1,
                $doc->student_name,
                $doc->doc_type,
                $doc->purpose,
                $this->getStatusText($doc->status),
                \Carbon\Carbon::parse($doc->created_at)->format('M d, Y'),
                $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'Student Name',
            'Document Type',
            'Purpose',
            'Status',
            'Date Requested',
            'Date Claimed',
        ];
    }

    private function getStatusText($status)
    {
        return match($status) {
            3 => 'Released',
            2 => 'Approved',
            1 => 'Pending',
            0 => 'Disapproved',
            default => 'Unknown',
        };
    }

    public function title(): string
    {
        return 'Male';
    }
}

class RequestedDocumentsFemaleSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['female']['details'])->map(function ($doc, $index) {
            return [
                $index + 1,
                $doc->student_name,
                $doc->doc_type,
                $doc->purpose,
                $this->getStatusText($doc->status),
                \Carbon\Carbon::parse($doc->created_at)->format('M d, Y'),
                $doc->date_claim && $doc->date_claim != '0000-00-00' ? \Carbon\Carbon::parse($doc->date_claim)->format('M d, Y') : 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'Student Name',
            'Document Type',
            'Purpose',
            'Status',
            'Date Requested',
            'Date Claimed',
        ];
    }

    private function getStatusText($status)
    {
        return match($status) {
            3 => 'Released',
            2 => 'Approved',
            1 => 'Pending',
            0 => 'Disapproved',
            default => 'Unknown',
        };
    }

    public function title(): string
    {
        return 'Female';
    }
}

