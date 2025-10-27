<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','gender','date_of_birth','phone_number','email','address','lga','state',
        'school','school_address','class_level','category','award_type','scholarship_amount',
        'application_year','current_year','status','guardian','guardian_contact','location','notes',
    ];
}