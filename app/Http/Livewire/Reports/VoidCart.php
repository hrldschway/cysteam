<?php

namespace App\Http\Livewire\Reports;

use App\Enums\ManagerCodeUsageType;
use App\Models\Cart;
use App\Models\ManagerCode;
use App\Models\User;
use App\Traits\Cart\CartVoidable;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class VoidCart extends Component
{
    use LivewireAlert, GenerateManagerCodeUsageTrait, CartVoidable;

    public $cart;

    public function mount($cartId)
    {
        $this->cart = Cart::find($cartId);
    }

    public function confirmCancelCart(int $cartId)
    {
        $cart = Cart::find($cartId);
        $this->dispatchBrowserEvent('cancel-cart-password-input', compact('cart'));
    }

    public function cancelCart(Cart $cart)
    {
        $this->setCartToVoid($cart);
        $this->emitTo('cart.receipt-detail', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cart was successfuly cancelled.',
        ]);
    }

    public function validateUserPassword(int $cartId, $attributes = [])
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

    public function validateManagerCode($cartId, $data)
    {
        $cart = Cart::find($cartId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($cart, $managerCode, ManagerCodeUsageType::CANCEL);

        return null; // Validation passed
    }

    public function render()
    {
        return view('livewire.reports.void-cart');
    }
}
