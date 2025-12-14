<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class CompletionExport implements FromCollection, WithHeadings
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
            [
                'Total Enrollments',
                $this->data['total'],
            ],
            [
                'Completed',
                $this->data['completed'],
            ],
            [
                'Pending',
                $this->data['pending'],
            ],
            [
                'Completion Rate (%)',
                $this->data['completion_rate'],
            ],
            [
                'Semester',
                $this->data['semester'],
            ],
            [
                'School Year',
                $this->data['school_year'],
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Metric',
            'Value',
        ];
    }
}
