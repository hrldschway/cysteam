<?php

namespace App\Http\Livewire\PurchaseRequests;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $purchaseRequest;
    public $supplierName;

    protected function rules()
    {
        return [
            'purchaseRequest.supplier_id' => ['bail', 'nullable', 'exists:suppliers,id'],
            'purchaseRequest.description' => ['bail', 'nullable']
        ];
    }

    public function mount($purchaseRequestId = null)
    {
        $this->purchaseRequest = PurchaseRequest::findOrNew($purchaseRequestId);

        if ($this->purchaseRequest->id && $this->purchaseRequest->supplier) {
            $this->supplierName = $this->purchaseRequest->supplier->name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->purchaseRequest->id ?
        'The purchase request was successfully updated.' :
        'The purchase request was successfully created.';

        $lastPurchaseRequestId = DB::table('purchase_requests')->latest()->pluck('id')->first();
        
        $this->purchaseRequest->user_id = auth()->user()->id;
        $this->purchaseRequest->state = PurchaseRequestState::IN_PROGRESS;
        $this->purchaseRequest->name = $this->purchaseRequest->id ? $this->purchaseRequest->name : 
            'PR' . '-' . str_pad($lastPurchaseRequestId + 1, 6, '0', STR_PAD_LEFT);
        $this->purchaseRequest->save();

        $this->closeModal();
        $this->emitTo('purchase-requests.customers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

        return redirect()->route('purchaseRequests.show', $this->purchaseRequest->id);
    }

    public function render()
    {
        return view('livewire.purchase-requests.form');
    }
}
