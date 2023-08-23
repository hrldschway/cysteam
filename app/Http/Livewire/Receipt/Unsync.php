<?php

namespace App\Http\Livewire\Receipt;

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
        try {
            DB::beginTransaction();
            $firestoreCartPath = Arr::get($data, 'data.firestoreCart.document.name') . '?updateMask.fieldPaths=state';
            $updatedFields = ['state' => ['stringValue' => 'completed']];
            $this->cartFirestoreService->updateCart($firestoreCartPath, $updatedFields);
            $this->firestoreCarts = collect(array_filter($this->cartFirestoreService->getCarts(), function ($item) {
                return isset($item['document']);
            }));
            DB::commit();
        } catch (\Throwable $th) {
            throw ($th);
            DB::rollBack();
        }
    }

    public function boot(CartFirestoreService $cartFirestoreService)
    {
        $this->cartFirestoreService = $cartFirestoreService;
    }

    public function mount()
    {
        $this->perPage = 15;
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
