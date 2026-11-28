<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemNotificationRead extends Model
{
    protected $table = 'system_notification_reads';

    public $timestamps = false;

    protected $fillable = [
        'reader_type',
        'reader_id',
        'notification_key',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }
}
