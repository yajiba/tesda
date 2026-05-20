<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class ScholarshipExport implements WithMultipleSheets
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [new ScholarshipSummarySheet($this->data)];
        
        foreach ($this->data['scholarships'] as $scholarship => $scholarshipData) {
            $sheets[] = new ScholarshipDetailsSheet($scholarship, $scholarshipData);
        }

        return $sheets;
    }
}

class ScholarshipSummarySheet implements FromCollection, WithHeadings
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = collect($this->data['scholarships'])->map(function ($scholarshipData, $scholarship) {
            return [
                $scholarship ?: 'Not Specified',
                $scholarshipData['male'],
                $scholarshipData['female'],
                $scholarshipData['total'],
            ];
        });

        // Calculate totals
        $totalMale = collect($this->data['scholarships'])->sum('male');
        $totalFemale = collect($this->data['scholarships'])->sum('female');
        $grandTotal = collect($this->data['scholarships'])->sum('total');

        // Add totals row
        if (count($this->data['scholarships']) > 0) {
            $rows->push([
                'TOTAL',
                $totalMale,
                $totalFemale,
                $grandTotal,
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Scholarship Type',
            'Male',
            'Female',
            'Total',
        ];
    }
}

class ScholarshipDetailsSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $scholarship;
    protected $scholarshipData;

    public function __construct($scholarship, $scholarshipData)
    {
        $this->scholarship = $scholarship;
        $this->scholarshipData = $scholarshipData;
    }

    public function collection()
    {
        return collect($this->scholarshipData['details']->unique('user_id'))->map(function ($enrollee, $index) {
            return [
                $index + 1,
                $enrollee->student_name,
                $enrollee->gender ?? 'N/A',
                $enrollee->qual_description,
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
        return $this->scholarship ?: 'Not Specified';
    }
}

