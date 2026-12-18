<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Override;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Admin extends Authenticatable implements HasMedia
{
    use HasApiTokens, Notifiable, InteractsWithMedia;

    protected $table='admin';

    protected $fillable = [
        'name',
        'email',
        'passowrd',
        'dob',
        'super_admin',
    ];

    public $hidden = [
        'passowrd'
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Roles::class, 'roles_admin','admin_id', 'role_id');
    }

    //use for check of admin
    public function hasPermissions(string $permission): bool
    {
        // if($this->super_admin)
        // {
        //     return true;
        // }
        return $this->roles()->whereHas('permissions', function ($query) use ($permission){
            $query->where('name', $permission);
        })->exists();
    }

    public function hasRole(string $role): bool
    {
        return $this->roles()
            ->where('name', $role)
            ->exists();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('admin_avatar')->singleFile();   
    }
}
