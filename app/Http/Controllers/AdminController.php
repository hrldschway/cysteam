<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Routes for roles
     *
     * @return void
     */
    public function rolesIndex()
    {
        $roles = Role::with('permissions')->with('users')->paginate();

        return view('admin.role.index', compact('roles'));
    }

    /**
     * Routes for permissions
     *
     * @return void
     */
    public function permissionsIndex()
    {
        $permissions = Permission::with('roles')->orderBy('name')->paginate();

        return view('admin.permission.index', compact('permissions'));
    }

    public function permissionsShow(Permission $permission)
    {
        return view('admin.permission.show', compact('permission'));
    }

    public function permissionsAddRole(Permission $permission)
    {
        $roles = Role::where('name', '<>', 'Super Admin')
                    ->whereDoesntHave('permissions', function ($query) use ($permission) {
                        $query->where('id', $permission->id);
                    })
                    ->get();
        
        return view('admin.permission.add.role', compact('permission', 'roles'));
    }

    public function permissionsAddRoleStore(Request $request, Permission $permission)
    {
        dd($request->all());
    }
}
