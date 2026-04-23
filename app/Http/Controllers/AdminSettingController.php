<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::first();

        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'school_address' => 'nullable|string',
            'school_phone' => 'nullable|string',
            'school_email' => 'nullable|email',
            'school_website' => 'nullable|string|max:255',
            'headmaster_name' => 'nullable|string',
            'headmaster_nip' => 'nullable|string',
            'skl_city' => 'nullable|string|max:255',
            'headmaster_title' => 'nullable|string|max:255',
            'skl_letter_date' => 'nullable|date',
            'skl_letter_number_format' => 'required|string',
            'skl_intro_text' => 'nullable|string',
            'skl_basis_text' => 'nullable|string',
            'label_pai' => 'nullable|string|max:255',
            'label_pkn' => 'nullable|string|max:255',
            'label_indo' => 'nullable|string|max:255',
            'label_mtk' => 'nullable|string|max:255',
            'label_sejarah' => 'nullable|string|max:255',
            'label_inggris' => 'nullable|string|max:255',
            'label_seni' => 'nullable|string|max:255',
            'label_penjas' => 'nullable|string|max:255',
            'label_sunda' => 'nullable|string|max:255',
            'label_simkomdig' => 'nullable|string|max:255',
            'label_dasar_keahlian' => 'nullable|string|max:255',
            'label_kompetensi_keahlian' => 'nullable|string|max:255',
            'label_category_nasional' => 'nullable|string|max:255',
            'label_category_kewilayahan' => 'nullable|string|max:255',
            'label_category_kejuruan' => 'nullable|string|max:255',
            'kop_line_1' => 'nullable|string|max:255',
            'kop_line_2' => 'nullable|string|max:255',
            'kop_line_3' => 'nullable|string|max:255',
            'kop_logo_left' => 'sometimes|file|image|max:2048',
            'kop_logo_right' => 'sometimes|file|image|max:2048',
            'signature' => 'sometimes|file|image|max:2048',
            'stamp' => 'sometimes|file|image|max:2048',
        ]);

        // Handle File Deletion
        $filesToHandle = [
            'kop_logo_left' => ['input' => 'remove_kop_logo_left', 'folder' => 'kop-logos'],
            'kop_logo_right' => ['input' => 'remove_kop_logo_right', 'folder' => 'kop-logos'],
            'signature' => ['input' => 'remove_signature', 'folder' => 'signatures'],
            'stamp' => ['input' => 'remove_stamp', 'folder' => 'stamps'],
        ];

        foreach ($filesToHandle as $column => $config) {
            $removeInput = $config['input'];
            $folder = $config['folder'];

            // If new file uploaded, delete old one
            if ($request->hasFile($column)) {
                if ($setting->$column) {
                    Storage::disk('public')->delete($setting->$column);
                }
                $path = $request->file($column)->store($folder, 'public');
                $validated[$column] = $path;
            } 
            // If remove checkbox checked, delete file and set null
            elseif ($request->has($removeInput)) {
                if ($setting->$column) {
                    Storage::disk('public')->delete($setting->$column);
                }
                $validated[$column] = null;
            }
        }

        $setting->update($validated);

        return back()->with('success', 'Pengaturan sekolah berhasil diperbarui.');
    }
}
