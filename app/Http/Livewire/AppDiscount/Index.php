<?php

namespace App\Http\Livewire\AppDiscount;

use App\Enums\DiscountType;
use App\Models\AppDiscount;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $appDiscountId;

    public $name, $discount, $type;
    public $is_percentage = false;

    public $types;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'discount' => ['numeric', 'required'],
            'is_percentage' => ['boolean', 'required'],
            'type' => ['required', new EnumValue(DiscountType::class)]
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->discount = '';
        $this->is_percentage = '';
        $this->type = '';
        $this->appDiscountId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        AppDiscount::updateOrCreate(['id' => $this->appDiscountId], [
            'name' => $this->name,
            'discount' => $this->discount,
            'is_percentage' => $this->is_percentage,
            'type' => $this->type
        ]);

        session()->flash('message', $this->appDiscountId ? 'App Discount was updated.' : 'App Discount was created.');

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->type) {
            $this->dispatchBrowserEvent('reset-selected-discount-type');
        }

        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($appDiscountId)
    {
        $appDiscount = AppDiscount::find($appDiscountId);
        $this->appDiscountId = $appDiscountId;

        $this->name = $appDiscount->name;
        $this->discount = $appDiscount->discount;
        $this->is_percentage = $appDiscount->is_percentage;
        $this->type = $appDiscount->type;

        $this->isModal = true;
    }

    public function confirmDelete($appDiscountId)
    {
        session()->flash('message', 'App Discount was deleted!');

        AppDiscount::find($appDiscountId)->delete();
    }

    public function confirm($appDiscountId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['appDiscountId' => $appDiscountId]);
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
        $appDiscounts = AppDiscount::searchAppDiscounts($this->search)->orderBy('name')->paginate(15);

        $this->types = DiscountType::getValues();

        return view('livewire.app-discount.index', compact('appDiscounts'));
    }
}
