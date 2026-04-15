<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'notes', 'return_date', 'user_id'];

    // Relasi ke User (Siapa yang menginput data ini)
    public function items()
{
    // Pastikan pakai belongsToMany dan sebutkan tabel bantunya 'lending_items'
    return $this->belongsToMany(Item::class, 'lending_items')
                ->withPivot('qty')
                ->withTimestamps();
}

public function user()
{
    return $this->belongsTo(User::class);
}

}
