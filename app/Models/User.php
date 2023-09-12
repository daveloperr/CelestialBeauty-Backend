<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'users';
    protected $hidden = ['password'];
    protected $fillable = [
        'user_id',
        'username',
        'full_name_raw',
        'full_name',
        'birthdate',
        'nationality',
        'employee_type',
        'cluster',
        'gender',
        'civil_status',
        'religion',
        'password',
        'contactEmail',
        'mobile_no',
        'telephone_no',
        'address',
        'govern_info',
        'contact_person',
        'edu_background',
        'role_id',
        'department_id',
        'designation_id',
        'profile_image',
        'cluster_id',
        'added_by',
        'updated_by',
        'deleted_by',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id')->select(['role_id', 'role_name', 'role_permissions']);
    }

    public function role_plain()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id')->select(['role_id', 'role_name']);
    }
    public function _added_by(){
        return $this->hasOne($this, 'user_id','added_by')->select(['user_id','full_name']);
    }

    public function _updated_by(){
        return $this->hasOne($this, 'user_id','updated_by')->select(['user_id','full_name']);
    }

    public function _deleted_by(){
        return $this->hasOne($this, 'user_id','deleted_by')->select(['user_id','full_name']);
    }
}
