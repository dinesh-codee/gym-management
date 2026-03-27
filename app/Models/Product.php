<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'image',
        'name',
        'price',
        'quantity',
        'status',
        'created_at',
        'deleted_at',
        'updated_at',
    ];
}
