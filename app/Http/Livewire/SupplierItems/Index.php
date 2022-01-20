<?php

namespace App\Http\Livewire\SupplierItems;

use App\Models\Supplier;
use App\Models\SupplierItem;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $supplierId;

    public $isModal = false;

    public $supplierItemId;

    protected function rules()
    {
        return [
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'price' => ['bail', 'numeric', 'required'],
            'remarks' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->item_id = '';
        $this->price = '';
        $this->remarks = '';
    }

    public function store()
    {
        $validated = $this->validate();

        SupplierItem::updateOrCreate(['id' => $this->supplierItemId], [
            'item_id' => $this->item_id,
            'price' => $this->price,
            'remarks' => $this->remarks,
        ]);

        session()->flash('message', $this->supplierItemId ? 'Supplier item was updated.' : 'Supplier item was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($supplierItemId)
    {
        $supplierItem = SupplierItem::find($supplierItemId);
        $this->supplierItemId = $supplierItemId;

        $this->item_id = $supplierItem->item_id;
        $this->price = $supplierItem->price;
        $this->remarks = $supplierItem->remarks;

        $this->isModal = true;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($supplierItemId)
    {
        session()->flash('status', 'Supplier item was deleted!');

        SupplierItem::find($supplierItemId)->delete();
    }

    public function confirm($supplierItemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['supplierItemId' => $supplierItemId]);
    }

    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
    }

    public function render(Supplier $supplier)
    {
        $supplier = Supplier::find($this->supplierId);

        $supplierItems = $supplier->supplierItems($this->search)->latest()->paginate(15);

        return view('livewire.supplier-items.index', compact('supplier', 'supplierItems'));
    }
}
