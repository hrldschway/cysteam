<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\DeviceState;
use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\UserDevice;
use App\Rules\ActiveUserDevice;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

/**
 * @group Authentication
 * 
 * APIs to manage the authentication of user.
 */
class AuthenticationController extends Controller
{
    /**
     * Login
     * 
     * Log in a user with the provided credentials.
     *
     * @unauthenticated
     * 
     * @bodyParam email string required Must be a valid email address. Example: superadmin@sprintydigital.com
     * @bodyParam password string required No-example
     * @bodyParam business_code string The business code in the environment and must be 6 characters. Example: CYSTSD
     * @bodyParam device_id string The device id of the current device. Example: 00000000-00000000-01234567-89ABCDEF
     * @bodyParam device_model string The device type. Example: iPhone
     * 
     * @param  Request $request
     * @return void
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['bail', 'required', 'string', 'email'],
            'password' => ['bail', 'required', 'string'],
            'business_code' => ['bail', 'required', 'size:6', 'in:' . env('BUSINESS_CODE')],
            'device_id' => ['bail', 'required', new ActiveUserDevice($request->email, $request->password)],
            'device_model' => ['bail', 'nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = request(['email', 'password']);

        if (!Auth::attempt($credentials))
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);

        $user = User::where('email', $request->email)->first();

        if ($user->is_suspended == 1)
            return response()->json([
                'message' => 'Your account is suspended. Please contact the administrator.'
            ], 403);

        $accessToken =  $request->user()->createToken('Personal Access Token')->accessToken;

        if (!$user->active_user_device) {
            $userDevice = UserDevice::firstOrNew([
                'user_id' => $user->id,
                'device_id' => $request->device_id,
            ]);
            $userDevice->access_token_id = object_get($user->active_access_token, 'id', null);
            $userDevice->model = $request->device_model;
            $userDevice->state = DeviceState::ACTIVE;
            $userDevice->save();
        }

        return response()->json([
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($request->user()),
            'business_group' => env('BUSINESS_GROUP'),
            'reward_points_endpoint' => env('REWARD_POINTS_ENDPOINT'),
            'points' => 200,
            'salesperson' => $request->user()->salesperson ? [
                "id" => $request->user()->salesperson->id,
                "description" => $request->user()->salesperson->description,
                "name" => $request->user()->name,
                "user_id" => $request->user()->id,
                'use_salesperson_discount' => (bool) $request->user()->salesperson->use_salesperson_discount,
                'is_for_booking' => (bool) $request->user()->salesperson->is_for_booking
            ] : [],
            'customers' => $request->user()->salesperson && $request->user()->salesperson->is_salesperson_customers == 1 ? 'salespersons/' . $request->user()->salesperson->id . '/customers' : 'customers',
            'items' => $request->user()->salesperson && $request->user()->salesperson->is_salesperson_items == 1 ? 'salespersons/' . $request->user()->salesperson->id . '/items' : 'items'
        ], 200);
    }

    /**
     * Register
     * 
     * Register a new user.
     *
     * @unauthenticated
     * 
     * @bodyParam name string The name of the user. Example: Admin
     * @bodyParam email string Must be unique from the records and a valid email address. Example: superadmin@sprintydigital.com
     * @bodyParam password string Must be at least 6 characters. No-example
     * 
     * @param  Request $request
     * @return void
     */
    public function register(Request $request)
    {
        // Validate the input data from the user.
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6'
        ]);

        // Check if validator fails and returns the validation messages.
        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        $accessToken = $user->createToken('Personal Access Token')->accessToken;

        return response()->json([
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'user' => $request->user()
        ], 201);
    }

    /**
     * Log out the currently logged in user.
     *
     * @param Request $request
     * @return void
     */
    public function logout(Request $request)
    {
        if (object_get($request->user(), 'active_user_device', false)) {
            $activeUserDevice = $request->user()->active_user_device;
            $activeUserDevice->state = DeviceState::INACTIVE;
            $activeUserDevice->save();
        }

        Cookie::queue(Cookie::forget('alertDisplay'));

        $request->user()->token()->revoke();

        return response()->json([
            'message' => 'Successfully logged out.'
        ]);
    }

    /**
     * Get the authenticated User
     *
     * @return [json] user object
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
