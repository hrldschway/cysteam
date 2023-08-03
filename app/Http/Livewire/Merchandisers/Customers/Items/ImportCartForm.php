<?php

namespace App\Http\Livewire\Merchandisers\Customers\Items;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\MerchandiserCustomer;
use App\Models\MerchandiserCustomerInventory;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class ImportCartForm extends ModalComponent
{
    use LivewireAlert;

    public $cart_id, $inventory_at;
    public $merchandiserCustomer;

    protected function rules()
    {
        return [
            'cart_id' => ['bail', 'required', 'exists:carts,id'],
            'inventory_at' => ['bail', 'required', 'date'],
        ];
    }

    public function mount($merchandiserCustomerId)
    {
        $this->merchandiserCustomer = MerchandiserCustomer::find($merchandiserCustomerId);
    }

    public function submit()
    {
        $this->validate();

        $cart = Cart::find($this->cart_id);
        $cartItems = CartItem::where('cart_id', $cart->id)->get();

        foreach ($this->merchandiserCustomer->merchandiserCustomerItems as $merchandiserCustomerItem) {
            foreach ($cartItems as $cartItem) {
                if ($merchandiserCustomerItem->item_id === $cartItem->item_id) {
                    $merchandiserCustomerInventory = new MerchandiserCustomerInventory();
                    $merchandiserCustomerInventory->merchandiser_customer_item_id = $merchandiserCustomerItem->id;
                    $merchandiserCustomerInventory->cart_id = $cart->id;
                    $merchandiserCustomerInventory->stocks = $cartItem->quantity;
                    $merchandiserCustomerInventory->inventory_at = Carbon::parse($this->inventory_at)->format('Y-m-d');
                    $merchandiserCustomerInventory->remarks = 'Imported from cart #' . $cart->id;  
                    $merchandiserCustomerInventory->is_new_stocks = true;
                    $merchandiserCustomerInventory->save();

                    $merchandiserCustomerItem->stocks += $merchandiserCustomerInventory->stocks;
                    $merchandiserCustomerItem->received_stocks_at = Carbon::parse($merchandiserCustomerInventory->inventory_at)->format('Y-m-d');
                    $merchandiserCustomerItem->save();
                }
            }
        }

        $this->closeModal();
        $this->emitTo('merchandisers.customers.items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cart/receipt was successfully imported.',
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.customers.items.import-cart-form');
    }
}
