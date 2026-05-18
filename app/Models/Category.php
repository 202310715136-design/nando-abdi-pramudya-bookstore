<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Tambahkan baris ini untuk mengizinkan kolom 'name' diisi lewat form
    protected $fillable = ['name'];

    // Relasi ke tabel Book (buku)
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}