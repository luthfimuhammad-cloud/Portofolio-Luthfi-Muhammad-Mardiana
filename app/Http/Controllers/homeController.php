<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use App\Models\Category;

class HomeController extends Controller
{
    public function home()
    {
        return view('layout.home');
    }

    public function about()
    {
        $biodata = Biodata::first();
        return view('layout.about', compact('biodata'));
    }

    public function hobi()
    {
        return view('layout.hobi');
    }

    public function contact()
    {
        return view('layout.contact');
    }

    public function biodata(Request $request)
    {
        $query = Biodata::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $biodata = $query->get();
        $categories = Category::all();

        return view('layout.biodata', compact('biodata', 'categories'));
    }

    public function createBiodata()
    {
        $categories = Category::all();
        return view('layout.biodata_create', compact('categories'));
    }

    public function storeBiodata(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'jurusan' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'tentang_saya' => 'required|string',
        ]);

        Biodata::create($validated);

        return redirect()->route('biodata_function')->with('success', 'Data biodata berhasil ditambahkan!');
    }

    public function showBiodata(Biodata $biodata)
    {
        return view('layout.biodata_detail', compact('biodata'));
    }

    public function editBiodata(Biodata $biodata)
    {
        $categories = Category::all();
        return view('layout.biodata_edit', compact('biodata', 'categories'));
    }

    public function updateBiodata(Request $request, Biodata $biodata)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'jurusan' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'tentang_saya' => 'required|string',
        ]);

        $biodata->update($validated);

        return redirect()->route('biodata_function')->with('success', 'Data biodata berhasil diperbarui!');
    }

    public function destroyBiodata(Biodata $biodata)
    {
        $biodata->delete();

        return redirect()->route('biodata_function')->with('success', 'Data biodata berhasil dihapus!');
    }

    public function destroyAllBiodata()
    {
        Biodata::truncate();

        return redirect()->route('biodata_function')->with('success', 'Semua data biodata berhasil dihapus!');
    }
}
