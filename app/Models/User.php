<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles ,SoftDeletes;

    protected $guard_name = 'web'; // IMPORTANT for Spatie

    protected $fillable = [
        'name',
        'email',
        'password',
        'company_name',
        'mobile',
        'country',
        'timezone',
        'created_by'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function ottPlatforms()
{
    return $this->hasMany(OttPlatform::class);
}


public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}

public function children()
{
    return $this->hasMany(User::class, 'created_by');
}

}
