<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['order_code', 'user_id', 'total_price', 'status', 'snap_token'];

    /**
     * Relasi: Setiap Orderan pasti dimiliki oleh satu User/Pembeli
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}