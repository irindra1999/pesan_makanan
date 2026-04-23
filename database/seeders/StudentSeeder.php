<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Student 1
        Student::updateOrCreate(
            ['nis' => '12345'],
            [
                'name' => 'Budi Santoso',
                'nisn' => '0012345678',
                'guardian_name' => 'Ahmad Santoso',
                'class' => 'XII IPA 1',
                'major' => 'IPA',
                'graduation_status' => 'Lulus',
                'qr_code_token' => Str::random(32),
                'release_date' => now(),
            ]
        );

        // Student 2
        Student::updateOrCreate(
            ['nis' => '12346'],
            [
                'name' => 'Siti Aminah',
                'nisn' => '0012345679',
                'guardian_name' => 'Nurhayati',
                'class' => 'XII IPS 2',
                'major' => 'IPS',
                'graduation_status' => 'Lulus',
                'qr_code_token' => Str::random(32),
                'release_date' => now(),
            ]
        );
    }
}
