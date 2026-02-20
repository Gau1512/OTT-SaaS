<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionGroup extends Model
{
    protected $fillable = ['name','slug'];

    public function permissions()
    {
        return $this->hasMany(\Spatie\Permission\Models\Permission::class, 'group_id');
    }
}
