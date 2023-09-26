<?php

namespace App\Http\Livewire\Dashboard;

use App\Models\CartItem;
use App\Models\Item;
use App\Traits\CartItemUpdateCostTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class CartItems extends Component
{
    use CartItemUpdateCostTrait;
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => ''],
        'selectedFilter' => ['except' => 'All'],
        'sortField' => ['except' => 'item'],
        'sortOrder' => ['except' => 'asc'],
    ];

    public $search;
    public $startDate;
    public $endDate;
    public $selectedFilter = 'All';
    public $sortField = 'item';
    public $sortOrder = 'asc';
    public $cartItemId;
    public $isModal = false;
    public $selectedItem;
    public $items;
    public $cost, $item_id;

    protected function rules()
    {       
        return [
            'cost' => ['numeric', 'required'],
        ];
    }

    private function resetForm()
    {
        $this->reset([
            'cost'
        ]);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openEditModal($cartItemId)
    {
        $cartItem = CartItem::find($cartItemId);
        $this->cartItemId = $cartItemId;

        $this->cost = $cartItem->cost;

        $item = Item::find($cartItem->item->id);
        $this->selectedItem = $item->name_with_brand;

        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;
        $this->resetForm();
    }

    public function store(CartItem $cartItem)
    {   
        $validated = $this->validate();

        $cartItem = CartItem::find($this->cartItemId);
        $this->updateItemCost($validated['cost'], $cartItem);

        session()->flash('message', 'Cart item cost was updated!');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function mount(Request $request)
    {
        $this->startDate = Carbon::parse($request->start)->startOfDay()->format('Y-m-d H:i:s') ?? Carbon::parse(now()->startOfDay())->format('Y-m-d H:i:s');
        $this->endDate = Carbon::parse($request->end)->endOfDay()->format('Y-m-d H:i:s') ?? Carbon::parse(now()->endOfDay())->format('Y-m-d H:i:s');
    }

    public function fetchData()
    {
        $query = CartItem::whereBetween('receipt_date', [$this->startDate, $this->endDate])
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->whereHas('cart', function ($query) {
                        $query->where('reference_number', 'LIKE', '%' . $this->search . '%')
                            ->orWhereHas('salesperson', function ($query) {
                                $query->whereHas('user', function ($query) {
                                    $query->where('name', 'LIKE', '%' . $this->search . '%');
                                });
                            });
                    })->orWhereHas('item', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    });
                });
            })
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->when($this->selectedFilter, function ($query) {
                if ($this->selectedFilter == 'cost_greater_than_price') {
                    $query->whereRaw('cart_items.cost > (cart_items.price * 1.12)');
                } elseif ($this->selectedFilter == 'cost_equal_to_price') {
                    $query->whereRaw('cart_items.cost = (cart_items.price * 1.12)');
                } elseif ($this->selectedFilter == 'zero_cost') {
                    $query->where('cart_items.cost', '=', 0);
                } elseif ($this->selectedFilter == 'zero_price') {
                    $query->where('cart_items.price', '=', 0);
                }
            })
            ->selectRaw('cart_items.*, items.name AS item_name, cart_items.price * 1.12 AS price_with_tax');

            if ($this->sortField == 'item') {
                $query->orderBy('items.name', $this->sortOrder);
            } else {
                $query->orderBy($this->sortField, $this->sortOrder);
            }

        return $query->paginate();
    }

    public function render()
    {
        $cartItems = $this->fetchData();

        return view('livewire.dashboard.cart-items', compact('cartItems'));
    }
}
