<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    use HasFactory;

    protected $table = 'tikets';

    protected $fillable = [
        'event_id',
        'tipe_tiket_id',
        'harga',
        'stok',
    ];

    // Relasi ke Event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    //  Relasi ke Tipe Tiket (BARU)
    public function tipeTiket()
    {
        return $this->belongsTo(TipeTiket::class, 'tipe_tiket_id');
    }

    // Relasi ke Detail Order
    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class);
    }

    // Relasi many-to-many ke Order
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'detail_orders')
            ->withPivot('jumlah', 'subtotal_harga');
    }
}
