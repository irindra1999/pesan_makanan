<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['subject_category_id', 'name', 'order'];

    public function category()
    {
        return $this->belongsTo(SubjectCategory::class, 'subject_category_id');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
