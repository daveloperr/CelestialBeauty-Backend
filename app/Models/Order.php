<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    public $timestamps = false; // Disable timestamps

    protected $fillable = [
        'user_id',
        'order_total_price',
        // 'order_datetime',
        'payment_method',
        'credit_card_number',
        'credit_card_expiry',
        'credit_card_cvv',
        'shipping_address',
        'shipping_apartment',
        'shipping_postal_code',
        'shipping_city',
        'shipping_region',
        'shipping_phone',
        'order_status',
    ];

    // RELATIONSHIP User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
