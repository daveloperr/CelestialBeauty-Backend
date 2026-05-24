<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';  // Ensure this matches your database table name
    protected $primaryKey = 'category_id'; // Ensure this matches your table's primary key
    public $timestamps = false; // If you don't use timestamps in the categories table
}
