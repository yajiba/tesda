<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class EnrolleeQualificationTypeExport implements WithMultipleSheets
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        $sheets = [new EnrolleeQualificationTypeSummarySheet($this->data)];
        
        foreach ($this->data['categories'] as $category => $categoryData) {
            $sheets[] = new EnrolleeQualificationTypeDetailsSheet($category, $categoryData);
        }

        return $sheets;
    }
}

class EnrolleeQualificationTypeSummarySheet implements FromCollection, WithHeadings
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        $rows = collect($this->data['categories'])->map(function ($categoryData, $category) {
            return [
                $category ?: 'Not Specified',
                $categoryData['male'],
                $categoryData['female'],
                $categoryData['total'],
            ];
        });

        // Calculate totals
        $totalMale = collect($this->data['categories'])->sum('male');
        $totalFemale = collect($this->data['categories'])->sum('female');
        $grandTotal = collect($this->data['categories'])->sum('total');

        // Add totals row
        $rows->push([
            'TOTAL',
            $totalMale,
            $totalFemale,
            $grandTotal,
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Qualification Type',
            'Male',
            'Female',
            'Total',
        ];
    }
}

class EnrolleeQualificationTypeDetailsSheet implements FromCollection, WithHeadings, WithTitle
{
    use Exportable;

    protected $category;
    protected $categoryData;

    public function __construct($category, $categoryData)
    {
        $this->category = $category;
        $this->categoryData = $categoryData;
    }

    public function collection()
    {
        return collect($this->categoryData['details']->unique('user_id'))->map(function ($enrollee, $index) {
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
        return $this->category ?: 'Not Specified';
    }
}

