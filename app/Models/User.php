<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'surname',
        'name',
        'login', // если есть
        'email',
        'email_verified_at',
        'password',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Отношение с заказами
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Accessor для полного имени
     */
    public function getFullNameAttribute()
    {
        return $this->surname . ' ' . $this->name;
    }

    /**
     * Проверка является ли пользователь администратором
     */
    public function isAdmin(): bool
    {
        return $this->login === 'admin'; // Упростили проверку - только по логину
    }

    /**
     * Override метода для поиска по логину или email
     */
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where('id', $value)
            ->orWhere('login', $value)
            ->orWhere('email', $value)
            ->first();
    }
}