<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';
    const DELETED_AT = 'deleted_ad'; // Sesuai kolom SQL: deleted_ad
    public $timestamps = false;

    protected $fillable = [
        'nama', 'email', 'password', 'status', 'role_id', 'last_login'
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login' => 'datetime',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function member()
    {
        return $this->hasOne(Member::class, 'user_id');
    }

    public function loans()
    {
        return $this->hasMany(Peminjaman::class, 'user_id');
    }

    public function hasRole(array|string $roles): bool
    {
        $roles = (array) $roles;
        return $this->role && in_array($this->role->role, $roles);
    }
}