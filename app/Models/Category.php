<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    /**
     * The scholarship admission settings that belong to the category.
     */
    public function scholarshipAdmissionSettings()
    {
        return $this->belongsToMany(ScholarshipAdmissionSetting::class, 'scholarship_admission_setting_categories');
    }

    /**
     * The class levels that belong to the category.
     */
    public function classLevels()
    {
        return $this->hasMany(ClassLevel::class);
    }
}
