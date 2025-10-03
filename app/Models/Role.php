<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_default',
        'permissions',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_default' => 'boolean',
        'permissions' => 'array',
    ];

    /**
     * The users that belong to the role.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Check if the role has a specific permission.
     *
     * @param  string  $permission
     * @return bool
     */
    public function hasPermission($permission)
    {
        $permissions = $this->permissions ?? [];
        return in_array($permission, $permissions);
    }

    /**
     * Assign a permission to the role.
     *
     * @param  string  $permission
     * @return void
     */
    public function assignPermission($permission)
    {
        $permissions = $this->permissions ?? [];
        
        if (!in_array($permission, $permissions)) {
            $permissions[] = $permission;
            $this->permissions = $permissions;
            $this->save();
        }
    }

    /**
     * Remove a permission from the role.
     *
     * @param  string  $permission
     * @return void
     */
    public function removePermission($permission)
    {
        $permissions = $this->permissions ?? [];
        
        if (($key = array_search($permission, $permissions)) !== false) {
            unset($permissions[$key]);
            $this->permissions = array_values($permissions);
            $this->save();
        }
    }

    /**
     * Get the default role.
     *
     * @return \App\Models\Role|null
     */
    public static function getDefault()
    {
        return static::where('is_default', true)->first();
    }

    /**
     * Boot the role model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($role) {
            if ($role->is_default) {
                // Prevent deletion of the default role
                return false;
            }
            
            // Reassign users to the default role if this role is deleted
            $defaultRole = static::getDefault();
            if ($defaultRole) {
                $role->users()->update([
                    'role_id' => $defaultRole->id,
                ]);
            }
            
            return true;
        });
    }
}
