<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class AssessedStudentsExport implements WithMultipleSheets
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
            new AssessedStudentsSummarySheet($this->data),
            new AssessedStudentsDetailsSheet($this->data),
        ];
    }
}

class AssessedStudentsSummarySheet implements FromCollection, WithHeadings, WithTitle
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
            ['Male', $this->data['male']],
            ['Female', $this->data['female']],
            ['Total', $this->data['total']],
        ]);
    }

    public function headings(): array
    {
        return [
            'Gender',
            'Count',
        ];
    }

    public function title(): string
    {
        return 'Summary';
    }
}

class AssessedStudentsDetailsSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['details'])->map(function ($student, $index) {
            return [
                $index + 1,
                $student->student_name,
                $student->gender ?? 'N/A',
                $student->qual_description,
                \Carbon\Carbon::parse($student->assessment_date)->format('M d, Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'Student Name',
            'Gender',
            'Qualification',
            'Assessment Date',
        ];
    }

    public function title(): string
    {
        return 'Details';
    }
}

