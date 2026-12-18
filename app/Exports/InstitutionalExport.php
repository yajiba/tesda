<?php

namespace App\Exports;

use Generator;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class InstitutionalExport implements FromGenerator, WithStrictNullComparison
{
    public function __construct(private array $data) {}

    public function generator(): Generator
    {
        $data = $this->data;
        yield ['Davao Oriental Polytechnic Institute'];
        yield [$data['title']];
        yield [$data['scopeLabel']];
        yield ['Generated', $data['generated'], 'Prepared by', $data['author']];
        yield array_values($data['headings']);
        foreach ($data['query']->lazy(500) as $row) {
            yield array_map(fn ($column) => $row->$column, $data['columns']);
        }
        yield [];
        foreach ($data['summary'] as $key=>$value) {
            yield [\App\Services\Reporting\ReportScope::title($key),$value];
        }
        yield ['Approved by', '______________________'];
    }
}
