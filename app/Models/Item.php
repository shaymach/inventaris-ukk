<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['category_id', 'name', 'total', 'repair'];

    // TAMBAHKAN INI:
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Dan relasi ke lending (untuk kolom lending di tabel item)
    // File: app/Models/Item.php

// app/Models/Item.php

public function lendings()
{
    return $this->belongsToMany(Lending::class, 'lending_items')
                ->withPivot('qty');
}

// Fitur hitung Available: Total - (Jumlah yang sedang dipinjam)
public function getAvailableAttribute()
{
    // Ambil jumlah barang yang dipinjam tapi BELUM dikembalikan
    $onLending = $this->lendings()->whereNull('return_date')->sum('lending_items.qty');

    // Asumsi: kolom 'total' sudah dikurangi jumlah repair di Controller Repair kamu
    return $this->total - $onLending;
}

// Fitur hitung Lending Total (Barang yang sedang diputar/dipinjam)
public function getLendingTotalAttribute()
{
    return $this->lendings()->whereNull('return_date')->sum('lending_items.qty');
}
}
