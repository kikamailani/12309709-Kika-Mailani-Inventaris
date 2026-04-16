<?php

namespace App\Http\Controllers;

use App\Exports\LendingExport;
use App\Models\Item;
use App\Models\Lending;
use App\Models\LendingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with('details.item')->latest()->get();

        return view('lendings.index', compact('lendings'));
    }

    public function create()
    {
        $items = Item::all();

        return view('lendings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_name' => 'required',
            'items' => 'required|array',
            'items.*.item_id' => 'required',
            'items.*.qty' => 'required|integer|min:1',
        ], [
            'borrower_name.required' => 'Nama wajib diisi',
            'items.*.item_id.required' => 'Item wajib dipilih',
            'items.*.qty.required' => 'Qty wajib diisi',
            'items.*.qty.min' => 'Qty minimal 1',
        ]);

        foreach ($request->items as $item) {

            $dbItem = Item::find($item['item_id']);

            if (! $dbItem) {
                return back()->with('error', 'Item tidak ditemukan');
            }

            if ($item['qty'] > $dbItem->available) {
                return back()->with('error', 'Qty melebihi stok untuk item: '.$dbItem->name);
            }
        }

        // SIMPAN
        $lending = Lending::create([
            'borrower_name' => $request->borrower_name,
            'keterangan' => $request->keterangan,
            'status' => 'pending',
        ]);

        foreach ($request->items as $item) {

            $dbItem = Item::find($item['item_id']);

            $dbItem->increment('lending_total', $item['qty']);

            $dbItem->decrement('available', $item['qty']);

            LendingDetail::create([
                'lending_id' => $lending->id,
                'item_id' => $item['item_id'],
                'total' => $item['qty'],
                'user_id' => Auth::id(),
            ]);
        }

        return redirect()->route('lendings.index')
            ->with('success', 'Lending berhasil ditambahkan');
    }

    public function destroyDetail($id)
    {
        $detail = LendingDetail::findOrFail($id);

        $item = Item::find($detail->item_id);

        // 🔥 cek kalau belum dikembalikan
        if (! $detail->returned_at) {
            $item->increment('available', $detail->total);
            $item->decrement('lending_total', $detail->total);
        }

        $lendingId = $detail->lending_id;
        $detail->delete();

        $remainingDetails = LendingDetail::where('lending_id', $lendingId)->count();

        if ($remainingDetails == 0) {
            Lending::find($lendingId)?->delete();
        }

        return back()->with('success', 'Item berhasil dihapus');
    }

    public function returnItem($id)
    {
        $detail = LendingDetail::findOrFail($id);

        if ($detail->returned_qty == $detail->total) {
            return back()->with('error', 'Barang sudah dikembalikan');
        }

        $item = Item::find($detail->item_id);

        $sisa = $detail->total - ($detail->returned_qty ?? 0);

        $item->increment('available', $sisa);

        $item->decrement('lending_total', $sisa);

        $detail->update([
            'returned_qty' => $detail->total,
            'returned_at' => now(),
        ]);

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    public function export()
    {
        return Excel::download(new LendingExport, 'lending.xlsx');
    }
}

