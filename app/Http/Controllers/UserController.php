<?php

namespace App\Http\Controllers;

use App\Enums\DeviceState;
use App\Enums\UserRole;
use App\Enums\NotificationType;
use App\Models\ReceiveNotification;
use App\Models\User;
use App\Traits\AttachTrait;
use App\Http\Requests\UserRequest;
use App\Models\AccessToken;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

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

        if ($request->employeeId) {
            return redirect($request->from . '?userId=' . $user->id)->with(['status' => 'User account was added!']);
        } elseif ($request->from) {
            return redirect(request()->from)->withStatus('Salesman was added.');
        }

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

        return redirect()->route('users.show', $user->id)->withStatus('User was updated!');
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
        $roles = Role::where('name', '!=', UserRole::SUPER_ADMIN())->get();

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
        $role = Role::find($request->role);
        $user->assignRole($role);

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
        $user->removeRole($role);

        return redirect()->route('users.show', compact('user'))->withStatus('Role was detached to the user!');
    }

    public function attachReceiveNotificationForm(User $user)
    {
        $notificationTypes = NotificationType::getValues();

        return view('user.notification', compact('user', 'notificationTypes'));
    }

    public function attachReceiveNotificationStore(Request $request, User $user)
    {
        if (!is_array($request->notificationType)) {
            $user->receiveNotifications()->delete();
            return redirect()->route('users.show', $user->id)->withStatus('Notification types was detached successfully.');
        } else {
            foreach ($user->receiveNotifications as $userNotification) {
                if (!in_array($userNotification->type, $request->notificationType)) {
                    $userNotification->delete();
                }
            }

            foreach ($request->notificationType as $type) {
                if ($user->receiveNotifications()->where('type', $type)->doesntExist()) {
                    $notification = new ReceiveNotification();
                    $notification->user_id = $user->id;
                    $notification->type = $type;
                    $notification->save();
                }
            }
        }

        return redirect()->route('users.show', $user->id)->withStatus('Notification type/s was attached successfully.');
    }

    public function detachReceiveNotification(User $user, ReceiveNotification $receiveNotification)
    {
        $receiveNotification->delete();

        return redirect()->route('users.show', $user->id)->withStatus('Notification type was detached successfully.');
    }

    public function logoutUserDevice(User $user, UserDevice $userDevice)
    {
        $userDeviceAccessToken = AccessToken::where('id', $userDevice->access_token_id)
            ->where('user_id', $user->id)->first();

        if ($userDeviceAccessToken) {
            $userDeviceAccessToken->revoked = true;
            $userDeviceAccessToken->save();
        } else {
            $userDeviceAccessToken = $user->active_access_token;
            $userDeviceAccessToken->revoked = true;
            $userDeviceAccessToken->save();
        }

        $userDevice->state = DeviceState::INACTIVE;
        $userDevice->save();

        return redirect()->route('users.show', $user->id)->withStatus('The user has been logged out to the device.');
    }
}
