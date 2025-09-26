<div>
    <div class="w-100 d-flex justify-content-end">
        <div class="dropdown dropdown-inline mb-2" onload="checkFontCookie()">
            <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Select Batch
            </a>
            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 200px">
                <!--begin::Navigation-->
                <ul class="navi navi-hover">
                    <li class="navi-header pb-1">
                        <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                            Batches:
                        </span>
                    </li>
                    @foreach ($batchNumbers as $batchNumber)
                        <li class="navi-item">
                            <button wire:click="selectBatchNumber('{{ $batchNumber }}')"
                                class="navi-link d-flex justify-content-start w-100">
                                <span class="navi-icon">
                                    @if ($batchNumber == $selectedBatchNumber)
                                        <i class="la la-check text-success"></i>
                                    @endif
                                </span>
                                <span class="navi-text text-left ml-5">
                                    {{ $batchNumber ?? 1 }}
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
                <!--end::Navigation-->
            </div>
        </div>

        <x-font-family />
    </div>

    <div class="DefaultClass" id="font">
        <div class="card card-custom">
            <div class="card-body">
                <div class="d-flex flex-col align-items-center justify-content-start">
                    <div class="w-100 d-flex justify-content-center">
                        @if ($companyLogo)
                            <img src="{{ $companyLogo->content }}" alt="" style="height: 100px; width: 180px">
                        @endif
                    </div>
                    <h1 class="text-dark mt-5 font-weight-bolder">
                        Material Receiving Report
                    </h1>
                    <div class="w-100 border-2 p-2 border-dark d-flex mt-4">
                        <div class="d-flex flex-col mr-5" style="width: 65%">
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Supplier ID:
                                </span>
                                <span class="text-md text-default">
                                    {{ $purchaseOrder->supplier_id }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Supplier:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($purchaseOrder->supplier, 'name') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    TIN Number:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($purchaseOrder->supplier, 'tin') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Terms:
                                </span>
                                <button wire:click="showTermsForm()" class="text-md text-default">
                                    {{ $purchaseOrder->terms ?? object_get($purchaseOrder->supplier, 'terms') }}
                                </button>
                            </div>
                            <div class="d-flex mb-2" style="line-height: 18px">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Receiving Warehouse:
                                </span>
                                <span class="text-md text-default"></span>
                            </div>
                            <div class="d-flex mb-2" style="line-height: 18px">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Due Date:
                                </span>
                                <span class="text-md text-default">
                                    {{ $purchaseOrder->due_date_at ? Carbon\Carbon::parse($purchaseOrder->due_date_at)->format('F j, Y') : null }}
                                </span>
                            </div>
                            @if ($purchaseOrder->transaction_number_type)
                                <div class="d-flex mb-2">
                                    <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                        {{ $purchaseOrder->transaction_number_type }} Number:
                                    </span>
                                    <span class="text-md text-default">
                                        {{ $purchaseOrder->transaction_number }}
                                    </span>
                                </div>
                                <div class="d-flex mb-2">
                                    <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                        {{ $purchaseOrder->transaction_number_type }} Date:
                                    </span>
                                    <span class="text-md text-default">
                                        {{ $purchaseOrder->transaction_number_date->format('F j, Y') }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="d-flex flex-col" style="width: 35%">
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    MRR Number:
                                </span>
                                @if ($mrrNumber)
                                    <button wire:click="showMRRNumberForm('update')" class="text-md text-default">
                                        {{ $mrrNumber }}
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-icon btn-primary" wire:click="showMRRNumberForm('create')">
                                        <i class="la la-pencil"></i>
                                    </button>
                                @endif
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    MRR Date:
                                </span>
                                <span class="text-md text-default">
                                    {{ date('F j, Y') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    Batch Number:
                                </span>
                                <button wire:click="showBatchNumberForm()" class="text-md text-default">
                                    {{ $selectedBatchNumber }}
                                </button>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    Invoice Date:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($payableTransaction, 'invoice_date') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 50%">
                                    Invoice Number:
                                </span>
                                <span class="text-md text-default">
                                    {{ object_get($payableTransaction, 'invoice_number') }}
                                </span>
                            </div>
                            <div class="d-flex mb-2" style="line-height: 18px">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Bank:
                                </span>
                                @if ($bankName)
                                    <button wire:click="showBankForm('update')" class="text-md text-default">
                                        {{ $bankName }}
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-icon btn-primary" wire:click="showBankForm('create')">
                                        <i class="la la-pencil"></i>
                                    </button>
                                @endif
                            </div>
                            <div class="d-flex mb-2" style="line-height: 18px">
                                <span class="text-md font-weight-bolder text-dark" style="min-width: 20%">
                                    Check No:
                                </span>
                                @if ($checkNumber)
                                    <button wire:click="showCheckNumberForm('update')" class="text-md text-default">
                                        {{ $checkNumber }}
                                    </button>
                                @else
                                    <button class="btn btn-xs btn-icon btn-primary"
                                        wire:click="showCheckNumberForm('create')">
                                        <i class="la la-pencil"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="border-2 border-dark mt-5 w-100" style="min-height: 500px">
                        <table class="w-100">
                            <thead>
                                <th class="border-end border-b-2 border-dark text-left">QTY</th>
                                <th class="border-end border-b-2 border-dark text-left">UOM</th>
                                <th class="border-end border-b-2 border-dark text-center">Item Description</th>
                                <th class="border-end border-b-2 border-dark text-right">Unit Cost</th>
                                <th class="border-end border-b-2 border-dark text-right">Total</th>
                                <th class="border-end border-b-2 border-dark text-right">MR#</th>
                                <th class="border-end border-b-2 border-dark text-right">PR#</th>
                                <th class="border-end border-b-2 border-dark text-right">PO#</th>
                            </thead>
                            <tbody>
                                @foreach ($receiptEntryInventories as $receiptEntryInventory)
                                    <tr class="text-lg">
                                        <td class="text-left">
                                            {{ $receiptEntryInventory->quantity }}
                                        </td>
                                        <td class="text-left">
                                            {{ App\Enums\UnitOfMeasurement::PIECE }}
                                        </td>
                                        <td class="text-left">
                                            {{ $receiptEntryInventory->item->name }}
                                        </td>
                                        <td class="text-right">
                                            @money($receiptEntryInventory->purchase_price ?? 0, 'PHP')
                                        </td>
                                        <td class="text-right">
                                            @money($receiptEntryInventory->total_amount ?? 0, 'PHP')
                                        </td>
                                        <td class="text-right">
                                            {{ $receiptEntryInventory->mrr_number ?? 'N/A' }}
                                        </td>
                                        <td class="text-right">
                                            {{ $purchaseOrder->purchase_request_id }}
                                        </td>
                                        <td class="text-right">
                                            {{ $purchaseOrder->purchase_order_no }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="w-100 d-flex align-items-start mt-10">
                        <div class="d-flex flex-col mr-10" style="width: 60%">
                            <div class="d-flex">
                                <span class="text-md font-weight-bolder text-dark mt-2" style="min-width: 15%">
                                    End User
                                </span>
                                <div class="form-group" style="width: 100%">
                                    <input wire:model="endUser" type="text"
                                        class="form-control mb-1 border-0 rounded-0 bg-secondary">
                                </div>
                            </div>
                            <div class="d-flex">
                                <span class="text-md font-weight-bolder text-dark mt-2" style="min-width: 15%">
                                    Remarks
                                </span>
                                <div class="form-group" style="width: 100%">
                                    <input wire:model="remarks" type="text"
                                        class="form-control mb-1 border-0 rounded-0 bg-secondary">
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-lg text-dark font-weight-bolder mr-2">
                                Vat:
                            </span>
                            <div class="d-flex flex-col w-150 text-right" style="min-width: 100px">
                                <span class="text-lg text-default font-weight-bold">
                                    @money($receiptEntryInventoryWithoutVatAmount, 'PHP')
                                </span>
                                <span class="text-lg text-default font-weight-bold border-b border-dark">
                                    @money($receiptEntryInventoryVatAmount, 'PHP')
                                </span>
                                <span class="text-lg text-default font-weight-bold">
                                    @money($receiptEntryInventoryTotalAmount, 'PHP')
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="w-100 d-flex justify-content-between mt-5 border-2 border-dark px-2 py-5">
                        @foreach ($signatoryTitles as $signatoryTitle)
                            <div class="d-flex flex-col align-items-center" style="width: 200px">
                                <span class="text-lg border-b border-dark text-center w-100" style="color: #aaa">
                                    <input wire:model="{{ Str::camel(Str::replace(' ', '', $signatoryTitle)) }}"
                                        type="text" class="form-control rounded-0 mb-1 border-0 bg-secondary">
                                </span>
                                <span class="text-dark text-lg font-weight-bold">
                                    {{ $signatoryTitle }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                    <div class="w-100 d-flex mt-5">
                        <span class="text-md text-dark font-weight-bold mr-2">
                            Print Date & Time:
                        </span>
                        <span class="text-md" style="color: #aaa">
                            {{ $currentDateAndTime }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
            <a href="{{ route('purchaseOrders.printMaterialReceivingReport', [
                'purchaseOrder' => $purchaseOrder->id,
                'batchNumber' => $selectedBatchNumber,
                'remarks' => $remarks,
                'endUser' => $endUser,
                'preparedBy' => $preparedBy,
                'checkedBy' => $checkedBy,
                'approvedBy' => $approvedBy,
            ]) }}"
                type="button" class="btn btn-primary font-weight-bold float-right mr-2" target="_blank">
                <i class="icon-xl la la-receipt"></i> Print
            </a>
        </div>
    </div>
</div>

@push('scripts')
    <script></script>
@endpush
