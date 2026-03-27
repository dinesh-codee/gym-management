<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'image',
        'phone',
        'address',
        'experience',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
