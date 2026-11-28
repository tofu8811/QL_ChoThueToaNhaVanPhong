<?php

namespace App\Models;

use App\Traits\HasUuidV7;
use Illuminate\Database\Eloquent\Model;

class SystemNotification extends Model
{
    use HasUuidV7;

    protected $table = 'system_notifications';

    protected $fillable = [
        'event_key',
        'target_role',
        'target_user_id',
        'building_id',
        'type',
        'category',
        'badge_text',
        'title',
        'subtitle',
        'action_url',
        'target_tab',
        'nav_id',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }
}
