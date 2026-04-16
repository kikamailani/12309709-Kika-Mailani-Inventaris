<?php

namespace App\Http\Controllers;

use App\Exports\ItemsExport;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category')->withCount('lendingDetails');

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->get();
        $categories = Category::all();

        return view('items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'stock' => 'required|integer',
        ], [
            'name.required' => 'Nama wajib diisi',
            'category_id.required' => 'Category wajib diisi',
            'stock.required' => 'Stock wajib diisi',
            'stock.integer' => 'Stock harus berupa angka',
        ]);

        Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'stock' => $request->stock,
            'available' => $request->stock,
            'repair' => 0,
            'lending_total' => 0,
        ]);

        return redirect()->route('items.index')
            ->with('success', 'Item berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'available' => 'required|integer',
            'new_broke' => 'nullable|integer|min:0',
        ]);

        $repair_lama = $item->repair ?? 0;
        $new_broke = $request->new_broke ?? 0;

        if ($new_broke > $request->available) {
            return back()
                ->withErrors(['new_broke' => 'Jumlah rusak tidak boleh melebihi stock!'])
                ->withInput();
        }

        $total_repair = $repair_lama + $new_broke;
        $stock_baru = $request->available - $new_broke;

        $item->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'available' => $stock_baru,
            'repair' => $total_repair,
        ]);

        return redirect()->route('items.index')
            ->with('success', 'Item berhasil diupdate');
    }

    public function destroy($id)
    {
        Item::destroy($id);

        return redirect()->route('items.index')
            ->with('success', 'Item berhasil dihapus');
    }

    // ✅ EXPORT SUDAH DIPERBAIKI
    public function export()
    {
        return Excel::download(
            new ItemsExport,
            'items-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
