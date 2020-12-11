<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\AttachTrait;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $users = User::searchUsers($request->get('searchUser'))->paginate(15);

        $users->appends(['searchUser' => $request->get('searchUser')]);

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        $user = new User($request->validated());

        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('users.index')->withStatus('User was created!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        $roles = $user->roles;

        return view('user.show', compact('user', 'roles'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        return view('user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, User $user)
    {
        $user->fill($request->validated());

        $user->password = Hash::make($request->password);

        $user->save();

        return redirect()->route('users.index')->withStatus('User was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->withStatus('User was deleted!');
    }

    /**
     * Show the form for attaching role to user.
     *
     * @param  \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function attachRoleForm(User $user)
    {
        $roles = Role::all('id', 'name');

        return view('user.role', compact('user', 'roles'));
    }

    /**
     * Store the attached role to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function attachRoleStore(Request $request, User $user)
    {
        $this->attach($request, $user, 'Role', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'users.show' : 'users.attachRoleForm'), compact('user'))->withStatus('Role was attached to the user!');
    }

    /**
     * Detach the shelve to the inventory.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function detachRole(User $user, Role $role)
    {
        $this->detach($user, $role);

        return redirect()->route('users.show', compact('user'))->withStatus('Role was detached to the user!');
    }
}
