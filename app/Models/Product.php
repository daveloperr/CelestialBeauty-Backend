<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    use HasFactory;


    protected $table = 'products'; // Explicitly mention the table name, if needed.


    protected $primaryKey = 'product_id'; // Set custom primary key.


    protected $fillable = [
        'productName',  // Product name
        'price',        // Price of the product
        'quantity',     // Quantity available
        'description',  // Product description
        'category',     // Category as a string
        'image',
        'isDeleted',
    ];


      // Define the relationship to the Category model
    //   public function category()
    //   {
    //       return $this->belongsTo(Category::class, 'category_id');
    //   }


    // Optionally, define relationships here if needed.
    // Example: If there’s a categories table and a relationship exists:
    // public function category() {
    //     return $this->belongsTo(Category::class, 'category_id');
    // }
}



