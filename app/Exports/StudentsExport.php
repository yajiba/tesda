<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class StudentsExport implements FromCollection, WithHeadings
{
    use Exportable;

    protected $students;

    public function __construct($students)
    {
        $this->students = $students;
    }

    public function collection()
    {
        return collect($this->students)->map(function ($student, $index) {
            return [
                $index + 1,
                $student->uli ?? 'N/A',
                $student->fname . ' ' . $student->mname . ' ' . $student->lname,
                $student->email,
                $student->contact ?? 'N/A',
                $student->address ?? 'N/A',
                $student->semester,
                $student->school_year,
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'ULI',
            'Name',
            'Email',
            'Contact',
            'Address',
            'Semester',
            'School Year',
        ];
    }
}
