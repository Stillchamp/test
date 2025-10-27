<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScholarshipAdmissionSetting extends Model
{
    protected $fillable = [
        'name',
        'status',
    ];

    /**
     * The categories that belong to the scholarship admission setting.
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'scholarship_admission_setting_categories');
    }

    /**
     * The award types that belong to the scholarship admission setting.
     */
    public function awardTypes()
    {
        return $this->belongsToMany(AwardType::class, 'scholarship_admission_setting_award_types');
    }
}
