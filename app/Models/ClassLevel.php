<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassLevel extends Model
{
    protected $guarded = [];

    /**
     * The category that the class level belongs to.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
