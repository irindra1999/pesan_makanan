<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('students.index');
    }

    public function check(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
        ]);

        $student = Student::where('nis', $request->search)
            ->orWhere('nisn', $request->search)
            ->first();

        if (! $student) {
            return back()->with('error', 'Data tidak ditemukan. Silakan periksa kembali nomor yang Anda masukkan.');
        }

        $releaseAt = $this->releaseAtFor($student);
        if ($releaseAt && now()->lt($releaseAt)) {
            return back()->with('error', 'Pengumuman belum dibuka. Silakan cek kembali pada '.$releaseAt->format('d-m-Y H:i').'.');
        }

        return redirect()->route('students.show', $student->qr_code_token);
    }

    public function show($token)
    {
        $student = Student::where('qr_code_token', $token)->firstOrFail();

        $releaseAt = $this->releaseAtFor($student);
        if ($releaseAt && now()->lt($releaseAt)) {
            return view('students.locked', compact('releaseAt'));
        }

        $letterDate = Setting::first()?->skl_letter_date;

        return view('students.show', compact('student', 'letterDate'));
    }

    public function download($token)
    {
        $student = Student::where('qr_code_token', $token)->firstOrFail();

        $releaseAt = $this->releaseAtFor($student);
        if ($releaseAt && now()->lt($releaseAt)) {
            return view('students.locked', compact('releaseAt'));
        }

        return view('students.skl', compact('student'));
    }

    private function releaseAtFor(Student $student)
    {
        if ($student->release_date) {
            return $student->release_date;
        }

        $setting = Setting::first();

        return $setting?->release_date;
    }
}
