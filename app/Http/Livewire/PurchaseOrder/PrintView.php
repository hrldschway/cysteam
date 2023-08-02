<?php

namespace App\Http\Livewire\PurchaseOrder;

use App\Enums\CompanyDetailType;
use App\Enums\PurchaseOrderDetailType;
use App\Enums\ReceiptDetailType;
use App\Models\CompanyDetail;
use App\Models\File;
use App\Models\PurchaseOrder;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class PrintView extends Component
{
    use LivewireAlert;

    public $purchaseOrderId;
    public $notesAndInstruction;

    protected function getPurchaseOrder()
    {
        return PurchaseOrder::find($this->purchaseOrderId);
    }

    public function updatedNotesAndInstruction($value)
    {
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            $purchaseOrder->notes_and_instruction = $this->notesAndInstruction;
            $purchaseOrder->save();
        }
    }

    public function mount(int $purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            $this->notesAndInstruction = $purchaseOrder->notes_and_instruction;
        }
    }

    public function render()
    {
        $purchaseOrder = $this->getPurchaseOrder();
        $companyLogo = File::where('file_type', CompanyDetail::class)->first()->url;
        $companyAddress = CompanyDetail::where('type', CompanyDetailType::ADDRESS())->first();
        $companyTelNo = CompanyDetail::where('type', CompanyDetailType::TELEPHONE_NO())->first();
        $companyMobileNo = CompanyDetail::where('type', CompanyDetailType::MOBILE_NO())->first();
        $companyEmailAddress = CompanyDetail::where('type', CompanyDetailType::EMAIL())->first();
        $preparedBy = CompanyDetail::where('type', PurchaseOrderDetailType::PREPARED_BY())->first();
        $checkedBy = CompanyDetail::where('type', PurchaseOrderDetailType::CHECKED_BY())->first();
        $requestedBy = CompanyDetail::where('type', PurchaseOrderDetailType::REQUESTED_BY())->first();
        $approvedBy = CompanyDetail::where('type', PurchaseOrderDetailType::APPROVED_BY())->first();
        $footNote = CompanyDetail::where('type', ReceiptDetailType::FOOT_NOTE())->first();
        return view('livewire.purchase-order.print-view', compact(
            'purchaseOrder',
            'companyLogo',
            'companyAddress',
            'companyTelNo',
            'companyMobileNo',
            'companyEmailAddress',
            'preparedBy',
            'checkedBy',
            'requestedBy',
            'approvedBy',
            'footNote'
        ));
    }
}
