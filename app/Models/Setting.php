<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'school_name',
        'school_address',
        'school_phone',
        'school_email',
        'school_website',
        'headmaster_name',
        'headmaster_nip',
        'skl_city',
        'headmaster_title',
        'logo',
        'signature',
        'stamp',
        'release_date',
        'skl_letter_number_format',
        'skl_intro_text',
        'skl_pleno_text',
        'skl_basis_text',
        'label_pai',
        'label_pkn',
        'label_indo',
        'label_mtk',
        'label_sejarah',
        'label_inggris',
        'label_seni',
        'label_penjas',
        'label_sunda',
        'label_simkomdig',
        'label_dasar_keahlian',
        'label_kompetensi_keahlian',
        'label_category_nasional',
        'label_category_kewilayahan',
        'label_category_kejuruan',
        'kop_line_1',
        'kop_line_2',
        'kop_line_3',
        'kop_logo_left',
        'kop_logo_right',
        'skl_letter_date',
    ];

    protected $casts = [
        'release_date' => 'datetime',
        'skl_letter_date' => 'date',
    ];
}
