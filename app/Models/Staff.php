<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    // Because your table name is 'staff' (singular), 
    // explicitly define it (otherwise Laravel expects 'staffs')
    protected $table = 'staff';

    // Fields that can be mass assigned
    protected $fillable = [
        'name',
        'address',
        'contact_number',
        'role',
    ];
}
