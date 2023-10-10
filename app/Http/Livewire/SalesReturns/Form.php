<?php

namespace App\Http\Livewire\SalesReturns;

use App\Models\SalesReturn;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $salesReturn;
    public $customerName;

    protected function rules()
    {
        return [
            'salesReturn.customer_id' => ['bail', 'required', 'exists:customers,id'],
            'salesReturn.date_at' => ['bail', 'required', 'date'],
            'salesReturn.reference_number' => ['bail', 'nullable'],
        ];
    }

    public function mount($salesReturnId = null)
    {
        $this->salesReturn = SalesReturn::findOrNew($salesReturnId);

        if ($this->salesReturn->id) {
            $this->customerName = $this->salesReturn->customer->name;
            $this->salesReturn->date_at = Carbon::parse($this->salesReturn->date_at)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->salesReturn->id
            ? 'The sales return was successfully updated.'
            : 'The sales return was successfully created.';

        $this->salesReturn->date_at = Carbon::parse($this->salesReturn->date_at)->format('Y-m-d');
        $this->salesReturn->save();

        $this->closeModal();
        $this->emitTo('sales-returns.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.sales-returns.form');
    }
}
