<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tickets';

    protected $fillable = [
        'ticket_id',
        'account_number',
        'account_name',
        // 'email',
        'phone_number',
        'address',
        // 'title',
        // 'type',
        'area',
        'cluster',
        'category',
        'description',
        'modem_picture',
        'timing',
        'status',
        'remarks',
        'feedback',
        'ratings',
        'updated_by',
        'deleted_by',
    ];

    public function getAddressAttribute($value)
    {
        return !$value? $value:unserialize($value);
    }

}
