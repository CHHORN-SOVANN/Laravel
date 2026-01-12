<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'tbl_users';
    protected $primaryKey = 'user_id';
    const STATUS_ACTIVE = 'Active';
    const STATUS_BLOCKED = 'Blocked';

    protected $fillable = [
        'FullName',
        'username',
        'email',
        'password',
        'profile_picture',
        'phone_number',
        'address',
        'role',
        'gender',
        'status',
        'date_of_birth',
        'email_verified_at'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
