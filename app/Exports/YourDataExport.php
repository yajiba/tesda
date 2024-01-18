<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Trainer;

class YourDataExport implements FromQuery, WithHeadings
{
    use Exportable;

    public function query()
    {
        // Retrieve your data from the database
        return Trainer::query();
    }

    public function headings(): array
    {
        // Specify the headings for your export
        return [
            'Column 1',
            'Column 2',
            // Add more columns as needed
        ];
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
    }
}
