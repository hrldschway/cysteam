<?php

namespace App\Http\Livewire\SupplierItems;

use App\Enums\ItemHistoryType;
use App\Events\Items\ItemHistoryWasGenerated;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\SupplierItem as SupplierItemModel;
use App\Traits\DiscountTrait;
use App\Traits\HistoryTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use HistoryTrait;

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $supplierId;

    public $isModal = false;

    public $supplierItemId;

    public $selectedItem;

    public $items;

    public $price, $remarks, $supplier_id, $item_id;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'supplier_id' => ['bail', 'required'],
            'item_id' => [
                'required',
                'exists:items,id',
                function ($attribute, $value, $fail) {
                    $exists = SupplierItemModel::where('item_id', $this->item_id)
                        ->where('supplier_id', $this->supplierId)
                        ->where('id', '!=', $this->supplierItemId)
                        ->exists();
                    if ($exists) $fail('The item is already selected.');
                }
            ],
            'price' => ['bail', 'numeric', 'required'],
            'remarks' => ['nullable'],
        ];
    }

    protected $validationAttributes = [
        'item_id' => 'item'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'item_id',
            'price',
            'remarks',
            'selectedItem',
            'supplierItemId',
            'items',
            'isButtonEnabled'
        ]);
    }

    public function getItems()
    {
        $this->dispatchBrowserEvent('load-items');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getItems();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->item_id) {
            $this->dispatchBrowserEvent('reset-selected-item');
        }
        
        $this->isModal = false;
        $this->resetForm();
    }

    public function openEditModal($supplierItemId)
    {
        $this->reset('isButtonEnabled');

        $supplierItem = SupplierItemModel::find($supplierItemId);
        $this->supplierItemId = $supplierItemId;

        $this->supplier_id = $supplierItem->supplier_id;
        $this->item_id = $supplierItem->item_id;
        $this->price = $supplierItem->price;
        $this->remarks = $supplierItem->remarks;

        $item = Item::find($supplierItem->item->id);
        $this->selectedItem = $item->name_with_brand;

        $this->isModal = true;
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $previousSupplierPrice = object_get(SupplierItemModel::find($this->supplierItemId), 'price', 0);
        $supplierItem = SupplierItemModel::updateOrCreate(['id' => $this->supplierItemId], [
            'supplier_id' => $validated['supplier_id'],
            'item_id' => $validated['item_id'],
            'price' => $validated['price'],
            'remarks' => $validated['remarks'],
            'discount' => 0,
        ]);

        $this->generateSupplierItemHistory($supplierItem);
        event(new ItemHistoryWasGenerated(ItemHistoryType::SUPPLIER(), $supplierItem->item_id, $previousSupplierPrice, $supplierItem->price, auth()->user()->id));
        session()->flash('message', $this->supplierItemId ? 'Supplier Item was updated.' : 'Supplier Item was created.');

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($supplierItemId)
    {
        session()->flash('message', 'Supplier Item was deleted!');

        SupplierItemModel::find($supplierItemId)->delete();
    }

    public function confirm($supplierItemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['supplierItemId' => $supplierItemId]);
    }

    public function mount($supplierId)
    {
        $this->supplier_id = $supplierId;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render(Supplier $supplier)
    {
        $supplier = Supplier::find($this->supplierId);

        $supplierItems = $supplier->supplierItems($this->search)->latest()->paginate(15);

        return view('livewire.supplier-items.index', compact('supplier', 'supplierItems'));
    }
}
