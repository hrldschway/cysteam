<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Routes for roles
     *
     * @return void
     */
    public function rolesIndex()
    {
        return view('admin.role.index');
    }

    public function rolesShow(Role $role)
    {
        return view('admin.role.show', compact('role'));
    }

    public function rolesAddPermission(Role $role)
    {
        $permissions = Permission::whereDoesntHave('roles', function ($query) use ($role) {
                            $query->where('id', $role->id);
                        })->orderBy('name')
                        ->get();

        return view('admin.role.add.permission', compact('role', 'permissions'));
    }

    public function rolesAddPermissionStore(Request $request, Role $role)
    {
        Validator::make($request->all(), [
            'permission_id' => ['bail', 'required', 'exists:permissions,id']
        ])->validate();

        $permission = Permission::find($request->permission_id);

        $role->givePermissionTo($permission);

        return redirect()->route('admin.roles.show', $role->id)->withStatus('Permission was given to role!');
    }

    public function rolesRemovePermission(Role $role, Permission $permission)
    {
        $role->revokePermissionTo($permission);

        return redirect()->route('admin.roles.show', $role->id)->withStatus('Permission was revoked from role!');
    }

    /**
     * Routes for permissions
     *
     * @return void
     */
    public function permissionsIndex()
    {
        return view('admin.permission.index');
    }

    public function permissionsShow(Permission $permission)
    {
        $roles = $permission->roles()->orderBy('id')->paginate();

        return view('admin.permission.show', compact('permission', 'roles'));
    }

    public function permissionsAddRole(Permission $permission)
    {
        $roles = Role::where('name', '<>', UserRole::SUPER_ADMIN)
                    ->whereDoesntHave('permissions', function ($query) use ($permission) {
                        $query->where('id', $permission->id);
                    })->orderBy('id')
                    ->get();
        
        return view('admin.permission.add.role', compact('permission', 'roles'));
    }

    public function permissionsAddRoleStore(Request $request, Permission $permission)
    {
        Validator::make($request->all(), [
            'role_id' => ['bail', 'required', 'exists:roles,id']
        ])->validate();

        $role = Role::find($request->role_id);

        $role->givePermissionTo($permission);

        return redirect()->route('admin.permissions.show', $permission->id)->withStatus('Role was added to permission!');
    }

    public function permssionsRemoveRole(Permission $permission, Role $role)
    {
        $role->revokePermissionTo($permission);

        return redirect()->route('admin.permissions.show', $permission->id)->withStatus('Role was removed from permission!');
    }
}
