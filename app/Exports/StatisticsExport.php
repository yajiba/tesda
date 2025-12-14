<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class StatisticsExport implements FromCollection, WithHeadings
{
    use Exportable;

    protected $stats;

    public function __construct($stats)
    {
        $this->stats = $stats;
    }

    public function collection()
    {
        return collect([
            [
                'Total Students',
                $this->stats['total_students'],
            ],
            [
                'Active Trainers',
                $this->stats['active_trainers'],
            ],
            [
                'Active Assessors',
                $this->stats['active_assessors'],
            ],
            [
                'Current Enrollments',
                $this->stats['current_enrollments'],
            ],
            [
                'Semester',
                $this->stats['semester'],
            ],
            [
                'School Year',
                $this->stats['school_year'],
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
