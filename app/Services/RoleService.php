<?php declare(strict_types = 1);

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Role;

class RoleService
{
    public function fillRoles()
    {
        $userRoles = UserRole::getValues();

        foreach ($userRoles as $userRole) {
            Role::firstOrCreate([
                'name' => $userRole
            ]);
        }
    }
}
