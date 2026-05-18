<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'book_id', 'quantity'];

    /**
     * Relasi: Setiap data di keranjang belanja pasti memiliki/merujuk ke satu Buku
     */
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }

    /**
     * Relasi Sekaligus: Merujuk ke User yang menginputnya (jika nanti dibutuhkan)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}