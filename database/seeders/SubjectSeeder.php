<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting = \App\Models\Setting::first();
        if (!$setting) return;

        $categories = [
            'nasional' => [
                'name' => $setting->label_category_nasional ?: 'Muatan Nasional',
                'subjects' => [
                    'grade_pai' => $setting->label_pai ?: 'Pendidikan Agama dan Budi Pekerti',
                    'grade_pkn' => $setting->label_pkn ?: 'Pendidikan Pancasila dan Kewarganegaraan',
                    'grade_indo' => $setting->label_indo ?: 'Bahasa Indonesia',
                    'grade_mtk' => $setting->label_mtk ?: 'Matematika',
                    'grade_sejarah' => $setting->label_sejarah ?: 'Sejarah Indonesia',
                    'grade_inggris' => $setting->label_inggris ?: 'Bahasa Inggris dan Bahasa Asing Lainnya',
                ]
            ],
            'kewilayahan' => [
                'name' => $setting->label_category_kewilayahan ?: 'Muatan Kewilayahan',
                'subjects' => [
                    'grade_seni' => $setting->label_seni ?: 'Seni Budaya',
                    'grade_penjas' => $setting->label_penjas ?: 'Pendidikan Jasmani, Olahraga dan Kesehatan',
                    'grade_sunda' => $setting->label_sunda ?: 'Bahasa Sunda',
                ]
            ],
            'kejuruan' => [
                'name' => $setting->label_category_kejuruan ?: 'Muatan Peminatan Kejuruan',
                'subjects' => [
                    'grade_simkomdig' => $setting->label_simkomdig ?: 'Simulasi dan Komunikasi Digital',
                    'grade_dasar_keahlian' => $setting->label_dasar_keahlian ?: 'Dasar Program Keahlian',
                    'grade_kompetensi_keahlian' => $setting->label_kompetensi_keahlian ?: 'Kompetensi Keahlian',
                ]
            ]
        ];

        $subjectMap = [];
        $order = 1;
        foreach ($categories as $catKey => $catData) {
            $category = \App\Models\SubjectCategory::create([
                'name' => $catData['name'],
                'order' => $order++
            ]);

            $subOrder = 1;
            foreach ($catData['subjects'] as $oldCol => $subName) {
                $subject = \App\Models\Subject::create([
                    'subject_category_id' => $category->id,
                    'name' => $subName,
                    'order' => $subOrder++
                ]);
                $subjectMap[$oldCol] = $subject->id;
            }
        }

        // Migrate existing grades from students table
        $students = \App\Models\Student::all();
        foreach ($students as $student) {
            foreach ($subjectMap as $oldCol => $subjectId) {
                if (!is_null($student->$oldCol)) {
                    \App\Models\Grade::updateOrCreate(
                        ['student_id' => $student->id, 'subject_id' => $subjectId],
                        ['grade' => $student->$oldCol]
                    );
                }
            }
        }
    }
}
