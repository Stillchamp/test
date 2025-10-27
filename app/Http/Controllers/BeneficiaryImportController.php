<?php

namespace App\Http\Controllers;

use App\Exports\BeneficiariesTemplateExport;
use App\Imports\BeneficiariesImport;
use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class BeneficiaryImportController extends Controller
{
    public function template()
    {
        return Excel::download(new BeneficiariesTemplateExport, 'beneficiaries_template.xlsx');
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'file' => ['required','file','mimes:xlsx,xls','max:8192'],
        ]);

        try {
            $import = new BeneficiariesImport();
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            Log::error('Excel import failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Import failed', 'error' => $e->getMessage()], 500);
        }

        $rows = $import->rows ?? [];
        $created = 0; $skipped = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $r) {
                if (!($r['name'] ?? null)) { $skipped++; continue; }

                // Map template to DB columns
                $data = [
                    'name'               => $r['name'],
                    'gender'             => $r['gender'] ?: null,
                    'date_of_birth'      => $r['dateOfBirth'] ?: null,
                    'phone_number'       => $r['phoneNumber'] ?: null,
                    'email'              => $r['email'] ?: null,
                    'address'            => $r['address'] ?: null,
                    'lga'                => $r['lga'] ?: null,
                    'state'              => $r['stateOfOrigin'] ?: null, // maps to 'state'
                    'school'             => $r['schoolName'] ?: null,    // maps to 'school'
                    'school_address'     => $r['schoolAddress'] ?: null,
                    // prefer current*; fallback to entry*
                    'class_level'        => $r['currentClassLevel'] ?: ($r['entryClassLevel'] ?: null),
                    'category'           => $r['currentCategory'] ?: ($r['entryCategory'] ?: null),
                    'award_type'         => $r['awardType'] ?: null,
                    'scholarship_amount' => $r['scholarshipAmount'] ?? $r['scholarship_amount'] ?? null,
                    'application_year'   => $r['applicationYear'] ?? $r['application_year'] ?? null,
                    'current_year'       => $r['currentYear'] ?? $r['current_year'] ?? null,
                    'status'             => $r['status'] ?? 'Active',
                    'guardian'           => $r['guardian'] ?: null,
                    'guardian_contact'   => $r['guardianContact'] ?: null,
                ];

                // Deduplicate only if we have email/phone
                $exists = false;
                if (!empty($data['email']) || !empty($data['phone_number'])) {
                    $exists = Beneficiary::query()
                        ->where(function ($q) use ($data) {
                            if (!empty($data['email'])) {
                                $q->orWhere('email', $data['email']);
                            }
                            if (!empty($data['phone_number'])) {
                                $q->orWhere('phone_number', $data['phone_number']);
                            }
                        })
                        ->exists();
                }
                if ($exists) { $skipped++; continue; }

                Beneficiary::create($data);
                $created++;
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('DB persist failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Import failed', 'error' => $e->getMessage()], 500);
        }

        return response()->json(['total' => count($rows), 'created' => $created, 'skipped' => $skipped]);
    }
}