<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

  protected $fillable = [
    'user_id',
    'table_number',
    'payment_place',
    'order_type',
    'status_paid',
    'total_price',
    'menu_id', // Tambahkan ini supaya Laravel bisa menyimpan menu_id
];


    // Relasi ke user (kasir)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke item transaksi
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function menu() {
    return $this->belongsTo(Menu::class);
}

}
