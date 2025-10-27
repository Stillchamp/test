<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarshipAdmissionSettingAwardType extends Model
{
    protected $fillable = [
        'scholarship_admission_setting_id',
        'award_type_id',
    ];
}
