<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduledEmail extends Model
{
    protected $fillable = [
        'user_id',
        'template_id',
        'recipients',
        'scheduled_at',
        'attachments',
        'is_sent'
    ];

    protected $casts = [
        'recipients' => 'array',
        'attachments' => 'array',
        'scheduled_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}