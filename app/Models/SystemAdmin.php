<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemAdmin extends Model
{
    use HasFactory;
    protected $fillable = [
        'admin_name',
        'employee_id',
        'role',
        'password'
    ];
    protected $hidden = ['password'];
       public function users()
    {
        return $this->hasMany(User::class, 'system_admin_id');
    }
}
