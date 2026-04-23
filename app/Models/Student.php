<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'birth_place',
        'birth_date',
        'birth_place_date',
        'nis',
        'nisn',
        'guardian_name',
        'class',
        'major',
        'graduation_status',
        'average_grade',
        'grade_pai',
        'grade_pkn',
        'grade_indo',
        'grade_mtk',
        'grade_sejarah',
        'grade_inggris',
        'grade_seni',
        'grade_penjas',
        'grade_sunda',
        'grade_simkomdig',
        'grade_dasar_keahlian',
        'grade_kompetensi_keahlian',
        'qr_code_token',
        'release_date',
    ];

    protected $casts = [
        'release_date' => 'datetime',
        'birth_date' => 'date',
    ];

    public function getFullBirthDetailsAttribute()
    {
        $birthPlace = $this->birth_place;
        $birthDate = $this->birth_date;

        if ($birthPlace && $birthDate) {
            \Carbon\Carbon::setLocale('id');
            return $birthPlace . ', ' . $birthDate->translatedFormat('j F Y');
        } elseif ($this->birth_place_date) {
            return $this->birth_place_date;
        } elseif ($birthPlace) {
            return $birthPlace;
        } elseif ($birthDate) {
            \Carbon\Carbon::setLocale('id');
            return $birthDate->translatedFormat('j F Y');
        }

        return '-';
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}
