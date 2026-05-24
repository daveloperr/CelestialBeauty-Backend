<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;




class users extends Model
{
    use HasFactory;


    protected $table = 'users'; // Explicitly mention the table name


    protected $primaryKey = 'user_id'; // Set primary key, default is 'id'


    protected $fillable = [
        'username',
        'contactEmail',
        'password',
        'role_id',
        'full_name_raw',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    // Add any necessary relationships
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }


    // Add accessors and mutators if needed
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }


   
}


