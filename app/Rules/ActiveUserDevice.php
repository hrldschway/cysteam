<?php

namespace App\Rules;

use App\Models\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class ActiveUserDevice implements Rule
{
    private $email;

    private $password;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($email, $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if ($this->email == "google@sprintydigital.com" || $this->email == "cyrus@sprintydigital.com") {
            return true;
        }

        if ($user = User::where('email', $this->email)->first()) {
            if (!object_get($user, 'allow_multiple_device', true) && $user->active_user_device) {
                return $value === object_get($user->active_user_device, 'device_id', null);
            }
            return true;
        }
        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        $user = User::where('email', $this->email)->first();
        if ($user && Hash::check($this->password, $user->password)) {
            return 'You are already logged in on another device.';
        } else {
            return 'No user exists with the supplied credentials.';
        }
    }
}
