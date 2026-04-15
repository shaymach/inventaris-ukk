<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Lending;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LendingController extends Controller
{
    public function index()
{
    $lendings = Lending::with('items', 'user')->get();
    $available_items = \App\Models\Item::all();

    // Pastikan HANYA 'lending.index', bukan 'staff.lending.index'
    return view('lending.index', compact('lendings', 'available_items'));
}

        public function store(Request $request)
{
    // 1. VALIDASI DATA DASAR
    $request->validate([
        'name' => 'required',
        'items' => 'required|array',
        'qtys' => 'required|array',
    ]);

    // 2. CEK STOK DULU (Jangan simpan apa pun sebelum semua stok aman)
    foreach ($request->items as $key => $itemId) {
        $item = Item::find($itemId);
        $qtyRequested = (int) $request->qtys[$key];

        if (!$item || $item->total < $qtyRequested) {
            // Jika ada satu saja barang yang kurang, LANGSUNG BATALKAN SEMUA
            return back()->with('error', "Stok '{$item->name}' tidak cukup!");
        }
    }

    // 3. JIKA LOLOS CEK STOK, BARU SIMPAN HEADERNYA
    $lending = Lending::create([
        'name' => $request->name,
        'notes' => $request->notes,
        'user_id' => auth()->id()
    ]);

    // 4. SIMPAN DETAIL & KURANGI STOK
    foreach ($request->items as $key => $itemId) {
        $qtyRequested = (int) $request->qtys[$key];
        $item = Item::find($itemId);

        // Masukkan ke tabel pivot
        $lending->items()->attach($itemId, ['qty' => $qtyRequested]);

        // Kurangi stok di tabel items secara permanen
        $item->decrement('total', $qtyRequested);
    }

    return back()->with('success', 'Peminjaman berhasil dicatat dan stok telah diperbarui!');
}

    public function returnItem($id) {
    $lending = Lending::findOrFail($id);

    // Mengisi tanggal kembali dengan waktu sekarang
    $lending->update(['return_date' => now()]);

    // KEMBALIKAN STOK (Ini yang bikin stok balik ke awal)
    foreach ($lending->items as $item) {
        $item->total += $item->pivot->qty;
        $item->save();
    }

    return back()->with('success', 'Barang berhasil dikembalikan!');
}

    public function export()
{
    $lendings = Lending::with('items')->get();
    $filename = "laporan_peminjaman_" . date('Y-m-d') . ".csv";

    $header = ["No", "Nama Peminjam", "Barang (Qty)", "Keterangan", "Tgl Pinjam", "Tgl Kembali", "Petugas"];

    $callback = function() use ($lendings, $header) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $header);

        foreach ($lendings as $index => $l) {
            // Gabungkan nama barang jadi satu teks
            $itemDetails = "";
            foreach($l->items as $i) {
                $itemDetails .= $i->name . " (" . $i->pivot->qty . " pcs); ";
            }

            fputcsv($file, [
                $index + 1,
                $l->name,
                $itemDetails,
                $l->notes ?? '-',
                $l->created_at->format('d/m/Y'),
                $l->return_date ? $l->return_date->format('d/m/Y') : 'Belum Kembali',
                $l->user->name
            ]);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ]);
}

public function destroy($id)
{
    $lending = Lending::findOrFail($id);

    // LOGIKA PENTING: Jika data dihapus tapi barang BELUM kembali,
    // stok barang harus dikembalikan dulu ke gudang/items.
    if (!$lending->return_date) {
        foreach ($lending->items as $item) {
            $item->total += $item->pivot->qty;
            $item->save();
        }
    }

    $lending->delete(); // Hapus data peminjaman (otomatis hapus di lending_items karena cascade)

    return back()->with('success', 'Data peminjaman berhasil dihapus dan stok dikembalikan!');
}
}
