<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AwardType extends Model
{
    protected $guarded = [];

    /**
     * The scholarship admission settings that belong to the award type.
     */
    public function scholarshipAdmissionSettings()
    {
        return $this->belongsToMany(ScholarshipAdmissionSetting::class, 'scholarship_admission_setting_award_types');
    }
}
