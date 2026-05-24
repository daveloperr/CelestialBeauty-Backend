<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'carts';

    protected $primaryKey = 'cart_id';  

    // Add 'isCheckoutDone' to the fillable attributes
    protected $fillable = [
        'user_id', 
        'product_id',
        'cart_quantity', 
        'total_price', 
        'cart_price',
        'isCheckoutDone', // Make sure 'isCheckoutDone' is fillable
        'created_at', 
        'updated_at'
    ];

    // Define the relationship to the 'Product' model
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Add any additional scopes or methods related to 'isCheckoutDone'
    // Example: Scope to get non-checked-out items
    public function scopeNonCheckedOut($query)
    {
        return $query->where('isCheckoutDone', 0);
    }

    public $timestamps = true;
}
