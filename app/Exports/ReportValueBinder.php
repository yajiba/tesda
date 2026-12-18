<?php

namespace App\Exports;

use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class ReportValueBinder extends DefaultValueBinder
{
    public static function unsafe($value): bool
    {
        return is_string($value) && preg_match('/^(?:[\t\r\n]|[\s\p{Z}\x{FEFF}]*[=+@-])/u', $value);
    }

    public function bindValue(Cell $cell, $value)
    {
        if (self::unsafe($value)) {
            $cell->setValueExplicit($value,DataType::TYPE_STRING);
            return true;
        }
        return parent::bindValue($cell,$value);
    }
}
