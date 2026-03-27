<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    // The table name was mistaken
    protected $table = 'contacts';

    protected $fillable = [
        'name', 'email', 'subject', 'message', 
    ];
}
