<?php

namespace App\Http\Livewire\BadOrders;

use App\Models\BadOrder;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $badOrder;
    public $customerName;

    protected function rules()
    {
        return [
            'badOrder.customer_id' => ['bail', 'required', 'exists:customers,id'],
            'badOrder.date' => ['bail', 'required', 'date'],
            'badOrder.reference_number' => ['bail', 'nullable'],
        ];
    }

    public function mount($badOrderId = null)
    {
        $this->badOrder = BadOrder::findOrNew($badOrderId);

        if ($this->badOrder->id) {
            $this->customerName = $this->badOrder->customer->name;
            $this->badOrder->date = Carbon::parse($this->badOrder->date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->badOrder->id
            ? 'The bad order was successfully updated.'
            : 'The bad order was successfully created.';

        $this->badOrder->date = Carbon::parse($this->badOrder->date)->format('Y-m-d');
        $this->badOrder->save();

        $this->closeModal();
        $this->emitTo('bad-orders.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.bad-orders.form');
    }
}
