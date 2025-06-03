<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Menentukan kolom-kolom yang dapat diisi secara massal
    protected $fillable = [
        'name',      // Nama menu
        'description', // Deskripsi menu
        'price',       // Harga menu
    ];
}
