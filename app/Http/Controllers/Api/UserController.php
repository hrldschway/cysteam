<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Http\Resources\UserResourceCollection;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request)
    {

		return User::where('id', '!=', auth()->id())
		->select('id', 'name', 'profile_photo_path as avatar')
		->get();
        // return response()->json(new UserResourceCollection(User::all()));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        
        $validator = Validator::make(
            $request->all(), [
                'user.first_name' => ['bail', 'required'],
                'user.last_name' => ['bail', 'required'],
                'user.gender' => ['bail', 'nullable'],
                'user.birthday' => ['bail', 'date', 'nullable']
            ]
        );

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $fullName = $validator->validated()['user']['first_name'] . ' ' . $validator->validated()['user']['last_name'];
        $firstName = $validator->validated()['user']['first_name'];
        $lastName = $validator->validated()['user']['last_name'];
        $gender = ucfirst($validator->validated()['user']['gender']);
        $birthday = $validator->validated()['user']['birthday'];

        $user->update([
            'name' => $fullName
        ]);

        $employee = $user->employee;
        !$employee && $employee = new Employee();
        $employee->user_id = $user->id;
        $employee->first_name = $firstName;
        $employee->last_name = $lastName;
        $employee->gender = $gender;
        $employee->birthday = $birthday;
        $employee->save();

        return response()->json([
            'data' => new UserResource($user),
            'message' => 'Your personal information was updated successfully!'
        ]);
    }

    public function accountSales()
    {
        $roles = [UserRole::SUPER_ADMIN, UserRole::MANAGER, UserRole::CASHIER];

        $users = User::whereHas('roles', function ($query) use ($roles) {
            $query->whereIn('name', $roles);
        })->get();

        return new UserResourceCollection($users);
    }

	public function getUserDetails(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'required|string'
        ]);
        
        return User::whereIn('id', $request->user_ids)
            ->select('id', 'name', 'profile_photo_path as avatar')
            ->get();
    }

	    /**
     * Get the authenticated user
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function currentUser(Request $request)
    {
        return $request->user();
    }

	    /**
     * Get the authenticated user
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function allUsers()
    {
		return User::where('id', '!=', auth()->id())
		->select('id', 'name', 'avatar')
		->get();
    }
}
