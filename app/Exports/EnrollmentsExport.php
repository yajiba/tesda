<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class EnrollmentsExport implements FromCollection, WithHeadings
{
    use Exportable;

    protected $enrollments;

    public function __construct($enrollments)
    {
        $this->enrollments = $enrollments;
    }

    public function collection()
    {
        return collect($this->enrollments)->map(function ($enrollment, $index) {
            return [
                $index + 1,
                $enrollment->student_name,
                $enrollment->subj_code,
                $enrollment->subj_description,
                $enrollment->grade ?? 'N/A',
                $enrollment->status == 1 ? 'Active' : 'Inactive',
                $enrollment->semester,
                $enrollment->school_year,
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'Student Name',
            'Subject Code',
            'Subject Description',
            'Grade',
            'Status',
            'Semester',
            'School Year',
        ];
    }
}
