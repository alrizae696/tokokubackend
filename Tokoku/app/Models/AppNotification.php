<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Named AppNotification to avoid collision with Illuminate\Notifications\Notification.
 */
class AppNotification extends Model
{
    public const UPDATED_AT = null; // only created_at

    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'reference_id',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read'    => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
