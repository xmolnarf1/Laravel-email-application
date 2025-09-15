<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'user_id', 'email', 'first_name', 'last_name', 'formal', 'greeting'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
