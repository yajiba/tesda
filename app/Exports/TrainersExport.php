<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class TrainersExport implements FromCollection, WithHeadings
{
    use Exportable;

    protected $trainers;

    public function __construct($trainers)
    {
        $this->trainers = $trainers;
    }

    public function collection()
    {
        return collect($this->trainers)->map(function ($trainer, $index) {
            return [
                $index + 1,
                $trainer->id,
                $trainer->fname . ' ' . $trainer->mname . ' ' . $trainer->lname,
                $trainer->email,
                $trainer->contact ?? 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'Trainer ID',
            'Name',
            'Email',
            'Contact',
        ];
    }
}
