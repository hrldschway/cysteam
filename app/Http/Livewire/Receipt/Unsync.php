<?php

namespace App\Http\Livewire\Receipt;

use App\Models\Customer;
use App\Services\Firestore\CartFirestoreService;
use App\Traits\CheckoutTrait;
use App\Traits\Customer\Pointable;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Unsync extends Component
{
    use CheckoutTrait, LivewireAlert, Pointable, WithPagination;

    protected CartFirestoreService $cartFirestoreService;

    public $perPage, $firestoreCarts;

    protected function getListeners()
    {
        return [
            'syncCart'
        ];
    }

    public function confirmSyncCart($selectedFirestoreCart)
    {
        $this->alert('info', 'Confirm Sync Cart', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'showConfirmButton' => true,
            'onConfirmed' => 'syncCart',
            'confirmButtonText' => 'Sync',
            'showCancelButton' => true,
            'onDismissed' => '',
            'reverseButtons' => true,
            'data' => ['firestoreCart' => $selectedFirestoreCart]
        ]);
    }

    public function syncCart($data)
    {
        $firestoreCart = Arr::get($data, 'data.firestoreCart.document.fields');

        try {
            DB::beginTransaction();
            $result = $this->processCart($firestoreCart);
            if ($result && $customer = Customer::find($firestoreCart['customer']['id'])) {
                $this->calculateRewardPoints($customer);
            }
            DB::commit();
        } catch (\Throwable $th) {
            throw ($th);
            DB::rollBack();
        }
    }

    public function mount(CartFirestoreService $cartFirestoreService)
    {
        $this->perPage = 15;
        $this->cartFirestoreService = $cartFirestoreService;
        $this->firestoreCarts = collect(array_filter($this->cartFirestoreService->getCarts(), function ($item) {
            return isset($item['document']);
        }));
    }

    public function render()
    {
        $offset = max(0, ($this->page - 1) * $this->perPage);
        $carts = $this->firestoreCarts->slice($offset, $this->perPage + 1);
        $paginatedCarts = new Paginator($carts, $this->perPage, $this->page);

        return view('livewire.receipt.unsync', compact('paginatedCarts'));
    }
}
