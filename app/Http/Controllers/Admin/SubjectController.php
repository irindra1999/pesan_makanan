<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\SubjectCategory;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $categories = SubjectCategory::with('subjects')->orderBy('order')->get();
        return view('admin.subjects.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $maxOrder = SubjectCategory::max('order') ?: 0;
        SubjectCategory::create(['name' => $request->name, 'order' => $maxOrder + 1]);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, SubjectCategory $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category->update(['name' => $request->name]);
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(SubjectCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeSubject(Request $request)
    {
        $request->validate([
            'subject_category_id' => 'required|exists:subject_categories,id',
            'name' => 'required|string|max:255'
        ]);
        $maxOrder = Subject::where('subject_category_id', $request->subject_category_id)->max('order') ?: 0;
        Subject::create([
            'subject_category_id' => $request->subject_category_id,
            'name' => $request->name,
            'order' => $maxOrder + 1
        ]);
        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $subject->update(['name' => $request->name]);
        return back()->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
