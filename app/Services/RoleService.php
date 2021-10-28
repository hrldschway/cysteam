<?php declare(strict_types = 1);

namespace App\Services;

use App\Enums\UserRole;
use Spatie\Permission\Models\Role;

class RoleService
{
    public function fillRoles()
    {
        $userRoles = UserRole::getValues();
        
        Role::whereNotIn('name', $userRoles)->delete();

        foreach ($userRoles as $userRole) {
            Role::firstOrCreate([
                'name' => $userRole
            ]);
        }
    }
}
