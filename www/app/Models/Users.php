<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    protected $fillable = [
        'full_name',
        'role',
        'is_active',
    ]; 
}
