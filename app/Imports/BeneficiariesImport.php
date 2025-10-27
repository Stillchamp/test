<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class BeneficiariesImport implements ToCollection, WithHeadingRow
{
    public array $rows = [];

    public function headingRow(): int
    {
        return 1; // your headers are on row 1
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // normalize keys to lowercase
            $row = array_change_key_case($row->toArray(), CASE_LOWER);

            $parseDate = function ($v) {
                if ($v === null || $v === '') return null;
                try {
                    if (is_numeric($v)) {
                        return ExcelDate::excelToDateTimeObject((float)$v)->format('Y-m-d');
                    }
                    return (new \DateTime((string)$v))->format('Y-m-d');
                } catch (\Throwable) { return null; }
            };
            $parseNumber = function ($v) {
                if ($v === null || $v === '') return null;
                $n = preg_replace('/[^\d.\-]/', '', (string)$v);
                return is_numeric($n) ? (float)$n : null;
            };

            $mapped = [
                'name'               => trim((string)($row['name'] ?? '')),
                'gender'             => trim((string)($row['gender'] ?? '')),
                'dateOfBirth'        => $parseDate($row['date_of_birth'] ?? null),
                'phoneNumber'        => trim((string)($row['phone_number'] ?? '')),
                'email'              => trim((string)($row['email'] ?? '')),
                'address'            => trim((string)($row['address'] ?? '')),
                'lga'                => trim((string)($row['lga'] ?? '')),
                'stateOfOrigin'      => trim((string)($row['state_of_origin'] ?? '')),
                'schoolName'         => trim((string)($row['school_name'] ?? '')),
                'schoolAddress'      => trim((string)($row['school_address'] ?? '')),
                'entryClassLevel'    => trim((string)($row['entry_class_level'] ?? '')),
                'entryCategory'      => trim((string)($row['entry_category'] ?? '')),
                'awardType'          => trim((string)($row['award_type'] ?? '')),
                'scholarshipAmount'  => $parseNumber($row['scholarship_amount'] ?? $row['scholarship amount'] ?? null),
                'applicationYear'    => ($y = $parseNumber($row['application_year'] ?? $row['application year'] ?? null)) ? (int)$y : null,
                'status'             => trim((string)($row['status'] ?? '')),
                'guardian'           => trim((string)($row['guardian'] ?? '')),
                'guardianContact'    => trim((string)($row['guardian_contact'] ?? '')),
                'currentCategory'    => trim((string)($row['current_category'] ?? '')),
                'currentClassLevel'  => trim((string)($row['current_class_level'] ?? '')),
                'currentYear'        => ($y = $parseNumber($row['current_year'] ?? $row['current year'] ?? null)) ? (int)$y : null,
            ];

            if ($mapped['name'] === '') continue; // require name

            $this->rows[] = $mapped;
        }
    }
}