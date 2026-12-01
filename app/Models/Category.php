<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name']; 

    // TAMBAHKAN KODE INI UNTUK MENGHUBUNGKAN KATEGORI KE BANYAK BUKU
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}