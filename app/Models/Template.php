<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'user_id', 'name', 'subject', 'content_text', 'content_html'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
