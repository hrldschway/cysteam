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
    public $isButtonEnabled = true;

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
    
    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'from_at',
            'to_at',
            'description',
            'purchasePlanningId',
            'isButtonEnabled',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;    
    }

    public function openEditModal($purchasePlanningId)
    {
        $this->reset('isButtonEnabled');

        $purchasePlanning = PurchasePlanning::find($purchasePlanningId);
        $this->purchasePlanningId = $purchasePlanningId;

        $this->from_at = $purchasePlanning->from_at;
        $this->to_at = $purchasePlanning->to_at;
        $this->description = $purchasePlanning->description;

        $this->isModal = true;
    }

    public function confirm($purchasePlanningId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['purchasePlanningId' => $purchasePlanningId]);
    }
    
    public function confirmDelete($purchasePlanningId)
    {
        session()->flash('message', 'Purchase planning was deleted!');

        PurchasePlanning::find($purchasePlanningId)->delete();
    }
    
    public function store()
    {
        $validated = $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        PurchasePlanning::updateOrCreate(['id' => $this->purchasePlanningId], [
            'from_at' => $validated['from_at'],
            'to_at' => $validated['to_at'],
            'description' => $validated['description']
        ]);

        session()->flash('message', $this->purchasePlanningId ? 'Purchase planning was updated.' : 'Purchase planning was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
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
