<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class AdminAnnouncementController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        return view('admin.announcement.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $validated = $request->validate([
            'release_date' => 'nullable|date',
        ]);

        $setting->update($validated);

        return back()->with('success', 'Waktu pengumuman berhasil diperbarui.');
    }
}
