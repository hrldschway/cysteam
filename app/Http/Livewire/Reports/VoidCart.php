<?php

namespace App\Http\Livewire\Reports;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class VoidCart extends Component
{
    use LivewireAlert;

    public $cart;

    public function mount($cartId)
    {
        $this->cart = Cart::find($cartId);
    }

    public function validateVoidPassword(int $cartId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function openVoidAlert(int $cartId)
    {
        $cart = Cart::select('id')->where('id', $cartId)->first();
        $this->dispatchBrowserEvent('void-cart-password-input', compact('cart'));
    }

    public function render()
    {
        return view('livewire.reports.void-cart');
    }
}
