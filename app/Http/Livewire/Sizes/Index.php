<?php

namespace App\Http\Livewire\Sizes;

use App\Enums\UnitOfMeasurement;
use App\Models\Size;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search = null;

    public $isModal = false;

    public $sizeId ;

    public $name, $unit_of_measurement, $quantity, 
        $width, $height, $length, $weight;

    public $unitOfMeasurements;

    protected function rules()
    {
        return [
            'name' => ['required'],
            'unit_of_measurement' => ['required', new EnumValue(UnitOfMeasurement::class)],
            'quantity' => ['required', 'numeric'],
            'width' => ['nullable', 'numeric'],
            'height' => ['nullable', 'numeric'],
            'length' => ['nullable', 'numeric'],
            'weight' => ['nullable', 'numeric'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->name = '';
        $this->unit_of_measurement = '';
        $this->quantity = '';
        $this->width = '';
        $this->height = '';
        $this->length = '';
        $this->weight = '';
        $this->sizeId = '';
    }

    public function store()
    {
        $validated = $this->validate();

        Size::updateOrCreate(['id' => $this->sizeId], [
            'name' => $this->name,
            'unit_of_measurement' => $this->unit_of_measurement,
            'quantity' => $this->quantity,
            'width' => $this->width,
            'height' => $this->height,
            'length' => $this->length,
            'weight' => $this->weight
        ]);

        session()->flash('message', $this->sizeId ? 'Size was updated.' : 'Size was created.');
        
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

    public function openEditModal($sizeId)
    {
        $size = Size::find($sizeId);
        $this->sizeId = $sizeId;

        $this->name = $size->name;
        $this->unit_of_measurement = $size->unit_of_measurement;
        $this->quantity = $size->quantity;
        $this->width = $size->width;
        $this->height = $size->height;
        $this->length = $size->length;
        $this->weight = $size->weight;

        $this->isModal = true;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($sizeId)
    {
        session()->flash('message', 'Size was deleted!');

        Size::find($sizeId)->delete();
    }

    public function confirm($sizeId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['sizeId' => $sizeId]);
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    } 

    public function render()
    {
        $sizes = Size::when($this->search, function($query) {
            $query->where('name', 'LIKE', '%' . $this->search . '%');
        })->paginate();

        $this->unitOfMeasurements = UnitOfMeasurement::getValues();
        
        return view('livewire.sizes.index', compact('sizes'));
    }
}
