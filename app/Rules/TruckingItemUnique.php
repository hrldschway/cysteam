<?php

namespace App\Rules;

use App\Models\Trucking;
use Illuminate\Contracts\Validation\Rule;

class TruckingItemUnique implements Rule
{
    public $trucking;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct( Trucking $trucking)
    {
        $this->trucking =  $trucking;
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
        return $this->trucking->truckingItems()
        ->where('item_id', $value)->count() === 0;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The Item is already on the list.';
    }
}
