<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viewing extends Model
{
    use HasFactory;

    protected $table = 'view_only';

    protected $fillable = ['Raw Materials', 'Price', 'Location', 'Point Person'];
}