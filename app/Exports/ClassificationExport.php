<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class ClassificationExport implements FromCollection, WithHeadings
{
    use Exportable;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data['classifications'])->map(function ($classification) {
            $maleCount = $this->data['male'][$classification] ?? 0;
            $femaleCount = $this->data['female'][$classification] ?? 0;
            $total = $maleCount + $femaleCount;

            return [
                $classification,
                $maleCount,
                $femaleCount,
                $total,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Classification',
            'Male',
            'Female',
            'Total',
        ];
    }
}

