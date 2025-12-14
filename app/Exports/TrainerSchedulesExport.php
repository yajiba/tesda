<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class TrainerSchedulesExport implements FromCollection, WithHeadings
{
    use Exportable;

    protected $schedules;

    public function __construct($schedules)
    {
        $this->schedules = $schedules;
    }

    public function collection()
    {
        return collect($this->schedules)->map(function ($schedule, $index) {
            return [
                $index + 1,
                $schedule->trainer_name,
                $schedule->subj_code,
                $schedule->subj_description,
                $schedule->section ?? 'N/A',
                $schedule->semester,
                $schedule->sy,
            ];
        });
    }

    public function headings(): array
    {
        return [
            '#',
            'Trainer Name',
            'Subject Code',
            'Subject Description',
            'Section',
            'Semester',
            'School Year',
        ];
    }
}
