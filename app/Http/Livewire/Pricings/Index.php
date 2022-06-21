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
    public $isButtonEnabled = true;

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

    public function updatedSearchQuery()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'name',
            'description',
            'sales_discount',
            'fixed_discount',
            'is_percentage',
            'discount_rate',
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

    public function openEditModal($pricingId)
    {
        $this->reset('isButtonEnabled');
        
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

    public function confirm($pricingId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['pricingId' => $pricingId]);
    }
    
    public function confirmDelete($pricingId)
    {
        session()->flash('status', 'Pricing was deleted!');

        Pricing::find($pricingId)->delete();
    }
    
    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        Pricing::updateOrCreate(['id' => $this->pricingId], [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'sales_discount' => $validated['sales_discount'],
            'fixed_discount' => $validated['fixed_discount'],
            'is_percentage' => $validated['is_percentage'],
            'discount_rate' => $validated['discount_rate']
        ]);

        session()->flash('message', $this->pricingId ? 'Pricing was updated.' : 'Pricing was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }

    public function render()
    {
        $pricings = Pricing::when($this->searchQuery, function($query) {
                $query->whereName($this->searchQuery);
            })->paginate();

        return view('livewire.pricings.index', compact('pricings'));
    }
}
