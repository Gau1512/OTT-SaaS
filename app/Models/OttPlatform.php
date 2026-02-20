<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OttPlatform extends Model
{

use SoftDeletes;
    protected $fillable = [
        'user_id',
        'platform_name',
        'subdomain',
        'custom_domain',
        'web_enabled',
        'android_enabled',
        'ios_enabled',
        'smart_tv_enabled',
        'default_language',
        'content_category'
    ];
protected $casts = [
    'content_category' => 'array',
];
    /*
    |--------------------------------------------------------------------------
    | Relationship
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
