<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class AssessmentStatusExport implements WithMultipleSheets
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
            new AssessmentStatusSummarySheet($this->data),
            new AssessmentStatusAssessedSheet($this->data),
            new AssessmentStatusOngoingSheet($this->data),
            new AssessmentStatusCompletedSheet($this->data),
        ];
    }
}

class AssessmentStatusSummarySheet implements FromCollection, WithHeadings, WithTitle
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
                'Assessed',
                $this->data['assessed']['male'],
                $this->data['assessed']['female'],
                $this->data['assessed']['total'],
            ],
            [
                'Ongoing',
                $this->data['ongoing']['male'],
                $this->data['ongoing']['female'],
                $this->data['ongoing']['total'],
            ],
            [
                'Completed',
                $this->data['completed']['male'],
                $this->data['completed']['female'],
                $this->data['completed']['total'],
            ],
            [
                'TOTAL',
                $this->data['assessed']['male'] + $this->data['ongoing']['male'] + $this->data['completed']['male'],
                $this->data['assessed']['female'] + $this->data['ongoing']['female'] + $this->data['completed']['female'],
                $this->data['assessed']['total'] + $this->data['ongoing']['total'] + $this->data['completed']['total'],
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Assessment Status',
            'Male',
            'Female',
            'Total',
        ];
    }

    public function title(): string
    {
        return 'Summary';
    }
}

class AssessmentStatusAssessedSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['assessed']['details'])->map(function ($student, $index) {
            return [
                $index + 1,
                $student->student_name,
                $student->gender ?? 'N/A',
                $student->qual_description,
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
        ];
    }

    public function title(): string
    {
        return 'Assessed';
    }
}

class AssessmentStatusOngoingSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['ongoing']['details'])->map(function ($student, $index) {
            return [
                $index + 1,
                $student->student_name,
                $student->gender ?? 'N/A',
                $student->qual_description,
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
        ];
    }

    public function title(): string
    {
        return 'Ongoing';
    }
}

class AssessmentStatusCompletedSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['completed']['details'])->map(function ($student, $index) {
            return [
                $index + 1,
                $student->student_name,
                $student->gender ?? 'N/A',
                $student->qual_description,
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
        ];
    }

    public function title(): string
    {
        return 'Completed';
    }
}

