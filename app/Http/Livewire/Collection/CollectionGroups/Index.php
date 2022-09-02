<?php

namespace App\Http\Livewire\Collection\CollectionGroups;

use App\Models\CollectionGroup;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $collectionGroupId;

    public $isModal = false;

    public $municipalities;

    public $customerId;

    public $name;

    protected function rules()
    {
        return [
            'name' => ['required']
        ];
    }

    public function mount($customerId)
    {
        $this->customerId = $customerId;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'collectionGroupId'
        ]);
    }

    public function store()
    {
        $validated = $this->validate();

        CollectionGroup::updateOrCreate(['id' => $this->collectionGroupId], [
            'name' => $this->name,
            'customer_id' => $this->customerId
        ]);

        session()->flash('message', $this->collectionGroupId ? 'Collection Group was updated.' : 'Collection Group was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {

        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($collectionGroupId)
    {
        $collectionGroup = CollectionGroup::find($collectionGroupId);
        $this->collectionGroupId = $collectionGroupId;

        $this->name = $collectionGroup->name;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($collectionGroupId)
    {
        session()->flash('message', 'Collection Group was deleted!');

        CollectionGroup::find($collectionGroupId)->delete();
    }

    public function confirm($collectionGroupId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['collectionGroupId' => $collectionGroupId]);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $customer = Customer::find($this->customerId);

        $collectionGroups = $customer->collectionGroups()->searchCollectionGroups($this->search)->latest()->paginate();

        return view('livewire.collection.collection-groups.index', compact('collectionGroups'));
    }
}
