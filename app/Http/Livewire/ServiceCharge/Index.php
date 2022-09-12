<?php

namespace App\Http\Livewire\ServiceCharge;

use App\Models\ServiceCharge;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $serviceChargeId;

    public $name, $rate;

    public $is_default = false;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'rate' => ['numeric', 'required'],
            'is_default' => ['bail', 'boolean', function ($attr, $value, $fail) {
                if (
                    $value && $hasDefaultServiceCharge = ServiceCharge::where('is_default', true)
                    ->where('id', '!=', $this->serviceChargeId)->exists()
                ) {
                    $fail('You already have a default service charge.');
                }
            }]
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'rate',
            'is_default',
            'serviceChargeId'
        ]);
    }

    public function store()
    {
        $validated = $this->validate();

        ServiceCharge::updateOrCreate(['id' => $this->serviceChargeId], [
            'name' => $this->name,
            'rate' => $this->rate,
            'is_default' => $this->is_default,
        ]);

        session()->flash('message', $this->serviceChargeId ? 'App Service Charge was updated.' : 'App Service Charge was created.');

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

    public function openEditModal($serviceChargeId)
    {
        $serviceCharge = ServiceCharge::find($serviceChargeId);
        $this->serviceChargeId = $serviceChargeId;

        $this->name = $serviceCharge->name;
        $this->rate = $serviceCharge->rate;
        $this->is_default = $serviceCharge->is_default;

        $this->isModal = true;
    }

    public function confirmDelete($serviceChargeId)
    {
        session()->flash('message', 'Service Charge was deleted!');

        ServiceCharge::find($serviceChargeId)->delete();
    }

    public function confirm($serviceChargeId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['serviceChargeId' => $serviceChargeId]);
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
        $serviceCharges = ServiceCharge::searchServiceCharges($this->search)->orderBy('name')->paginate(15);

        return view('livewire.service-charge.index', compact('serviceCharges'));
    }
}
