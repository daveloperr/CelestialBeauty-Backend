<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'roles';

    protected $fillable = [
        'role_id',
        'role_name',
        'role_permissions',
        'added_by',
        'updated_by',
        'deleted_by',
    ];

    public function _added_by(){
        return $this->hasOne(User::class, 'user_id','added_by')->select(['user_id','full_name']);
    }
}
