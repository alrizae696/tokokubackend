<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'shop_name',
        'address',
        'origin_city_id',
        'identity_doc',
        'approval_status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'approval_status' => ApprovalStatus::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
