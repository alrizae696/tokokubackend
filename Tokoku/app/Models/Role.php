<?php

namespace App\Models;

use App\Enums\RoleName;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public $timestamps = false;

    protected $fillable = ['role_name'];

    protected function casts(): array
    {
        return [
            'role_name' => RoleName::class,
        ];
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }
}
