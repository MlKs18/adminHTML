<?php

namespace App\Traits;
use App\Models\Role;
use App\Models\Permission;
trait HasRolesAndPermissions
{
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * @return mixed
     */
    public function permissions()
    {
        return $this->role->permissions;
    }

    /**
     * @param $permission
     * @return bool
     */
    public function hasPermission($permission)
    {
        foreach ($this->permissions() as $per){
            if($per->slug ===$permission){
                return true;
            }
        }
        return false;
    }

}
