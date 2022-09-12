<?php

namespace App\Http\Livewire\BadOrders;

use App\Models\BadOrder;
use App\Models\Customer;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $isModal = false;

    public $badOrderId;

    public $customer_id, $date, $reference_number;

    public $customers;

    public $selectedCustomer;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'customer_id' => ['required'],
            'date' => ['date', 'required'],
            'reference_number' => ['nullable']
        ];
    }

    protected $validationAttributes = [
        'customer_id' => 'customer'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'customer_id',
            'date',
            'reference_number',
            'badOrderId',
            'customers',
            'isButtonEnabled',
            'selectedCustomer'
        ]);
    }

    public function getCustomers()
    {
        $this->dispatchBrowserEvent('load-customers');
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->getCustomers();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;

        if ($this->customer_id) {
            $this->dispatchBrowserEvent('reset-selected-customer');
        }

        $this->resetForm();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $badOrder = BadOrder::updateOrCreate(['id' => $this->badOrderId],[
            
            'customer_id' => $validated['customer_id'],
            'reference_number' => $validated['reference_number'],
        ]);

        $badOrder->date = $this->date;
        $badOrder->save();

        session()->flash('message', $this->badOrderId ? 'Bad Order was updated.' : 'Bad Order was created.');

        $this->isButtonEnabled = false;

        $this->closeCreateModal();
    }

    public function openEditModal($badOrderId)
    {
        $this->reset('isButtonEnabled');
        
        $badOrder = BadOrder::find($badOrderId);
        $this->badOrderId = $badOrderId;

        $this->customer_id = $badOrder->customer_id;
        $this->date = Carbon::parse($badOrder->date)->format('Y-m-d');
        $this->reference_number = $badOrder->reference_number;

        $customer = $badOrder->customer;
        $this->selectedCustomer = $customer->company;
        $this->getCustomers();

        $this->isModal = true;
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function confirmDelete($badOrderId)
    {
        session()->flash('message', 'Bad Order was deleted!');

        BadOrder::find($badOrderId)->delete();
    }

    public function confirm($badOrderId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['badOrderId' => $badOrderId]);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $badOrders = BadOrder::when($this->search, function ($query) {
            $query->whereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->orderBy('id', 'DESC')->paginate();


        return view('livewire.bad-orders.index', compact('badOrders'));
    }
}
