<?php

namespace App\Http\Livewire\PurchasePlanning;

use App\Models\PurchasePlanning;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $searchQuery;   

    public $isModal = false;

    public $purchasePlanningId;

    public $from_at, $to_at, $description;

    protected function rules()
    {
        return [    
            'from_at' => ['bail', 'date','required'],
            'to_at' => ['bail', 'date', 'required', 'after_or_equal:from_at'],
            'description' => ['bail', 'required']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->from_at = '';
        $this->to_at = '';
        $this->description = '';
        $this->purchasePlanningId = '';
    }

    public function store()
    {

        $validated = $this->validate();

        PurchasePlanning::updateOrCreate(['id' => $this->purchasePlanningId], [
            'from_at' => $this->from_at,
            'to_at' => $this->to_at,
            'description' => $this->description
        ]);

        session()->flash('message', $this->purchasePlanningId ? 'Purchase planning was updated.' : 'Purchase planning was created.');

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

    public function openEditModal($purchasePlanningId)
    {
        $purchasePlanning = PurchasePlanning::find($purchasePlanningId);
        $this->purchasePlanningId = $purchasePlanningId;

        $this->from_at = $purchasePlanning->from_at;
        $this->to_at = $purchasePlanning->to_at;
        $this->description = $purchasePlanning->description;

        $this->isModal = true;
    }

    public function confirmDelete($purchasePlanningId)
    {
        session()->flash('message', 'Purchase planning was deleted!');

        PurchasePlanning::find($purchasePlanningId)->delete();
    }

    public function confirm($purchasePlanningId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['purchasePlanningId' => $purchasePlanningId]);
    }

    public function updateSearchQuery()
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
        $purchasePlannings = PurchasePlanning::searchPurchasePlannings($this->searchQuery)->orderByDesc('created_at')->paginate(15);

        return view('livewire.purchase-planning.index', compact('purchasePlannings'));
    }
}
