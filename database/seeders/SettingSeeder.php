<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'school_name' => 'SMA NEGERI 1 CONTOH',
                'school_address' => 'Jl. Pendidikan No. 123, Kota Contoh, Jawa Barat 12345',
                'school_phone' => '(021) 1234567',
                'school_email' => 'info@sman1contoh.sch.id',
                'school_website' => 'www.sman1contoh.sch.id',
                'headmaster_name' => 'DR. H. NAMA KEPALA, M.Pd',
                'headmaster_nip' => '19700101 199501 1 001',
                'release_date' => now()->addDays(1),
                'skl_intro_text' => 'Yang bertanda tangan di bawah ini, Kepala [SCHOOL_NAME] menerangkan bahwa:',
                'skl_pleno_text' => 'Berdasarkan hasil Rapat Pleno Dewan Guru [SCHOOL_NAME] tentang Kelulusan Peserta Didik Tahun Pelajaran [YEAR_START]/[YEAR_END], yang bersangkutan dinyatakan:',
                'kop_line_1' => 'PEMERINTAH PROVINSI JAWA BARAT',
                'kop_line_2' => 'DINAS PENDIDIKAN',
            ]
        );
    }
}
