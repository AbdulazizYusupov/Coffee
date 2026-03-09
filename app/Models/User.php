<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'surname',
        'username',
        'password',
        'phone',
        'photo',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'region',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => 'boolean',
            'date_of_birth' => 'date',
        ];
    }

    // ✅ Mana shu eng muhim qism!
    public function getAuthIdentifierName(): string
    {
        return 'username';
    }
}