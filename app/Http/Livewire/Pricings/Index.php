<?php

namespace App\Http\Livewire\Pricings;

use App\Models\Pricing;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1]
    ];

    public $searchQuery = '';

    public $isModal = false;

    public $pricingId;

    public $name, $description, $sales_discount, $fixed_discount, $discount_rate;
    public $is_percentage = 1;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'description' => ['nullable'],
            'sales_discount' => ['nullable', 'integer', 'between:0,100'],
            'fixed_discount' => ['nullable', 'numeric', 'min:0', function($attribute, $value, $onFailure) {
                return Str::contains($value, '-') ? $onFailure('Enter a valid fixed discount.') : null;
            }],
            'is_percentage' => ['nullable'],
            'discount_rate' => ['nullable', 'integer', 'between:0,100']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->sales_discount = '';
        $this->fixed_discount = '';
        $this->is_percentage = '';
        $this->discount_rate = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Pricing::updateOrCreate(['id' => $this->pricingId], [
            'name' => $this->name,
            'description' => $this->description,
            'sales_discount' => $this->sales_discount,
            'fixed_discount' => $this->fixed_discount,
            'is_percentage' => $this->is_percentage,
            'discount_rate' => $this->discount_rate
        ]);

        session()->flash('message', $this->pricingId ? 'Pricing was updated.' : 'Pricing was created.');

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

    public function openEditModal($pricingId)
    {
        $pricing = Pricing::find($pricingId);
        $this->pricingId = $pricingId;

        $this->name = $pricing->name;
        $this->description = $pricing->description;
        $this->sales_discount = $pricing->sales_discount;
        $this->fixed_discount = $pricing->fixed_discount;
        $this->is_percentage = $pricing->is_percentage;
        $this->discount_rate = $pricing->discount_rate;

        $this->isModal = true;
    }

    public function confirmDelete($pricingId)
    {
        session()->flash('status', 'Pricing was deleted!');

        Pricing::find($pricingId)->delete();
    }

    public function confirm($pricingId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['pricingId' => $pricingId]);
    }

    public function render()
    {
        $pricings = Pricing::when($this->searchQuery, function($query) {
                $query->whereName($this->searchQuery);
            })->paginate();

        return view('livewire.pricings.index', compact('pricings'));
    }
}
