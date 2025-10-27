<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BeneficiariesTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'name','gender','date_of_birth','phone_number','email','address','lga','state',
            'school','school_address','class_level','category','award_type','scholarship_amount',
            'application_year','status','guardian','guardian_contact','location',
        ];
    }

    public function array(): array
    {
        // Empty rows; just provide headers
        return [];
    }
}