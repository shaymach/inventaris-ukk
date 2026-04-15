<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
{
    // Kita ambil datanya
    $items = Item::all();

    // Pastikan diarahkan ke folder staff
    return view('staff.item.index', compact('items'));
}
public function store(Request $request) {
    $request->validate([
        'category_id' => 'required',
        'name' => 'required',
        'total' => 'required|integer',
    ]);

    Item::create([
        'category_id' => $request->category_id,
        'name' => $request->name,
        'total' => $request->total,
        'repair' => 0, // Default awal 0
    ]);

    return back()->with('success', 'Barang berhasil ditambah!');
}

    public function edit($id) {
        $item = Item::findOrFail($id);
        $categories = Category::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id) {
        $item = Item::findOrFail($id);

        // Logika: Jika ada "New Broken Item", kurangi "Total" dan tambah ke "Repair"
        $newBroken = $request->new_broken_item ?? 0;

        $item->name = $request->name;
        $item->category_id = $request->category_id;
        $item->total = $request->total - $newBroken; // Total berkurang
        $item->repair = $item->repair + $newBroken;  // Repair bertambah
        $item->save();

        return redirect()->route('items.index')->with('success', 'Barang berhasil diperbarui!');
    }
    // FITUR EXPORT EXCEL (Format CSV - Ringan & Offline)
    public function export() {
    $items = Item::with('category')->get();
    $filename = "inventaris_barang_" . date('Y-m-d') . ".csv";

    // Header sesuai permintaanmu
    $header = ["Category", "Name Item", "Total", "Repair Total", "Last Update"];

    $callback = function() use ($items, $header) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $header);

        foreach ($items as $item) {
            fputcsv($file, [
                $item->category->name,               // Category
                $item->name,                        // Name Item
                $item->total,                       // Total
                $item->repair,                      // Repair Total
                $item->updated_at->format('d-m-Y H:i') // Last Update (Tgl-Bulan-Thn Jam:Menit)
            ]);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ]);
}

    public function showLendingDetail($id) {
        $item = Item::with('lendings')->findOrFail($id);
        $lendings = $item->lendings;
        return view('admin.items.lending_detail', compact('item', 'lendings'));
    }
}
