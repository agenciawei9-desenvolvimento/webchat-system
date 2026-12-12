<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = ['name','email','password','role','is_active'];
    protected $hidden = ['password'];
    protected $casts = ['is_active'=>'boolean'];

    public function isAdmin(): bool { return $this->role === 'admin'; }
}
