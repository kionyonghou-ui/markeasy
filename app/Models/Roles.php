<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roles extends Model
{
  protected $table='roles';

  protected $fillable = [
    'title',
    'descrption'
  ];

  public function admin()
  {
    return $this->belongsToMany(Admin::class, 
      'roles_admin', 'roles_id', 'admin_id'
    );
  }

  public function permissions()
  {
    return $this->belongsToMany(Permission::class, 
      'permissions_role', 'role_id', 'permission_id'
    );
  }
}