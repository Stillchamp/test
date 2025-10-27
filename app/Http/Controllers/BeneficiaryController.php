<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Illuminate\Http\Request;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        // Simple list; add filters/pagination later if needed
        $items = Beneficiary::orderByDesc('id')->get();
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required','string','max:255'],
            'email'       => ['nullable','email','max:255'],
            'gender'      => ['required','string','max:50'],
            'category'    => ['required','string','max:100'],
            'award_type'  => ['required','string','max:100'],
            'notes'       => ['nullable','string'],
            'status'      => ['nullable','string','max:50'],
            'phone_number'=> ['nullable','string','max:100'],
        ]);

        $data['status'] = $data['status'] ?? 'Active';

        $beneficiary = Beneficiary::create($data);

        return response()->json($beneficiary, 201);
    }
}