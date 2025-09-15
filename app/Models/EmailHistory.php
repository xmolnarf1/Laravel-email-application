<?php

// app/Models/EmailHistory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailHistory extends Model
{
    use HasFactory;

    protected $table = 'email_history';

    protected $fillable = [
        'user_id',
        'template_id',
        'contact_id',
        'sent_at',
        'subject',
        'content_text',
        'content_html',
        'meta'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'meta' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

}