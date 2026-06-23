<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'supplier_code',
        'supplier_name',
        'pic_name',
        'phone_number',
        'email',
        'address',
        'is_active',
        'status',
    ];
}