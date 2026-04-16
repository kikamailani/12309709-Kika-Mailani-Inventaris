<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('divisi', 'like', '%'.$request->search.'%');
            });
        }

        $categories = $query->latest()->paginate(5);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'divisi' => 'required',
        ], [
            'name.required' => 'Nama wajib diisi',
            'divisi.required' => 'Divisi wajib diisi',
        ]);

        Category::create([
            'name' => $request->name,
            'divisi' => $request->divisi,
        ]);

        return redirect('/categories')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'divisi' => 'required',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'divisi' => $request->divisi,
        ]);

        return redirect('/categories')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();

            return redirect()->back()->with('success', 'Kategori berhasil dihapus');
        } catch (QueryException $e) {
            return redirect()->back()->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh item!');
        }
    }
}
