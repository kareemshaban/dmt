<?php

namespace App\Imports;

use App\Models\ContactInfo;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\StringValueBinder;

class ContactInfoImport extends StringValueBinder implements ToModel, WithCustomValueBinder
{
    /**
     * Map each row to a ContactInfo model
     */
    public function model(array $row)
    {
        $phone = trim($row[0] ?? '');
        if ($phone === '') return null;

        // Clean Excel formulas or wrong formatting
        $phone = ltrim($phone, '=');

        // Add "+" if missing
        if ($phone[0] !== '+') {
            $phone = '+' . $phone;
        }

        return new ContactInfo([
            'phone'    => $phone,
            'name'     => $row[1] ?? 'new contact',
            'user_ins' => auth()->id(),
            'user_upd' => auth()->id(),
        ]);
    }

    /**
     * Force Excel values to be treated as text, not numbers or formulas
     */
    public function bindValue(Cell $cell, $value)
    {
        if (is_string($value)) {
            $value = trim($value);
            $value = ltrim($value, '=');
        }

        // Always set as string to preserve '+' and prevent formula conversion
        $cell->setValueExplicit($value, DataType::TYPE_STRING);
        return true;
    }
}
