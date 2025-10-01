<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Order Info
                    </h3>
                </div>

                <div class="card-toolbar">
                    @if ($purchaseOrder->is_completed)
                        @if ($hasNoReceiptEntryInventory && $hasNoPayable)
                            <div wire:ignore>
                                <button wire:click="revert({{ $purchaseOrder->id }})" class="btn btn-sm btn-primary mr-2">
                                    <i class="la la-undo-alt icon-md pr-0"></i>
                                    Revert
                                </button>
                            </div>
                        @endif
                        <span class="label label-light-success label-inline">
                            <i class="la la-check-double icon-md text-success mr-1"></i>
                            <span class="font-weight-bolder">COMPLETED</span>
                        </span>
                    @else
                        @if ($purchaseOrder->has_receipt_entry_inventory_without_payable)
                            <button class="btn btn-sm btn-primary mr-2"
                                wire:click='$emit("openModal", "modal.purchase-order.receipt-entry-submit", {{ json_encode(['purchaseOrderId' => $purchaseOrder->id]) }})'>
                                <i class="icon-md la la-send"></i> Submit To Payable
                            </button>
                        @else
                            <button class="btn btn-sm btn-secondary mr-2" disabled style="cursor: not-allowed">
                                <i class="icon-md la la-send"></i> Submit To Payable
                            </button>

                            @if ($purchaseOrder->is_finalized)
                                <button class="btn btn-sm btn-primary" wire:click="confirmCompletePurchaseOrder">
                                    <i class="icon-md la la-check-circle"></i> Mark As Completed
                                </button>
                            @endif
                        @endif
                    @endif
                </div>
            </div>

            <div class="card-body pt-0">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Purchase Order No.</span>
                                        </td>

                                        <td>
                                            <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}">
                                                {{ $purchaseOrder->purchase_order_no }}
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>

                                        <td>
                                            {{ $purchaseOrder->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> State</span>
                                        </td>

                                        <td>
                                            {{ $purchaseOrder->state }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Supplier</span>
                                        </td>

                                        <td>
                                            @if ($purchaseOrder->supplier()->exists())
                                                <a href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">
                                                    {{ $purchaseOrder->supplier->name }}
                                                </a>
                                            @endif
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Ordered Amount</span>
                                        </td>

                                        <td>
                                            @money($purchaseOrder->total_ordered_amount ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Cost Amount</span>
                                        </td>

                                        <td>
                                            @money($purchaseOrder->total_cost ?? 0, 'PHP')
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Actual Payable Amount</span>
                                        </td>

                                        <td>
                                            @if (empty((float) $purchaseOrder->payable_amount) && $purchaseOrder->total_cost)
                                                <span class="badge badge-warning">
                                                    Finalize the receipt entries to see the payable amount.
                                                </span>
                                            @else
                                                @money($purchaseOrder->payable_amount ?? 0, 'PHP')
                                            @endif
                                        </td>
                                    </tr>

                                    @if ($purchaseOrder->purchaseOrderItems->first()->receiptEntry->is_saved)
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Invoice No</span>
                                            </td>
                                            <td>
                                                <input wire:change="setInvoiceNumber($event.target.value)"
                                                    name="invoiceNumber" value="{{ $purchaseOrder->invoice_number }}"
                                                    type="text"
                                                    class="form-control
                                                    @if ($invoiceNumberStatusMessage) border-success @endif">

                                                @if ($invoiceNumberStatusMessage)
                                                    <span class="valid-feedback mr-2 d-block" role="alert">
                                                        <strong>{{ $invoiceNumberStatusMessage }}</strong>
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="align-top">
                                            @livewire(
                                                'uploads.upload-care',
                                                [
                                                    'fileId' => $purchaseOrder->id,
                                                    'fileType' => get_class($purchaseOrder),
                                                    'parentLivewireComponent' => 'purchase-orders.receipt-entry',
                                                    'parentListener' => 'refresh',
                                                    'buttonLabel' => 'Upload File',
                                                ],
                                                key('purchase-order-upload-file-' . $purchaseOrder->id)
                                            )
                                        </td>
                                        <td class="align-top">
                                            <div class="d-flex align-items-center flex-wrap">
                                                @foreach ($supportingFiles as $file)
                                                    <button
                                                        class="btn btn-light d-flex align-items-center font-weight-bold mr-2 mb-2">
                                                        <a href="{{ $file->url }}" target="_blank">
                                                            <i
                                                                class="{{ $file->data['isImage'] ? 'flaticon2-photograph' : 'flaticon-file-2' }}"></i>
                                                            <span class="text-dark-50">
                                                                {{ $file->name }}
                                                            </span>
                                                        </a>
                                                        <i wire:click="edit({{ $file->id }})" wire:loading.remove
                                                            wire:target="edit({{ $file->id }})"
                                                            class="flaticon-edit text-warning ml-5"></i>
                                                        <span wire:loading wire:target="edit({{ $file->id }})"
                                                            class="spinner spinner-track spinner-warning spinner-sm ml-5 mr-6"
                                                            role="status" aria-hidden="true"></span>
                                                        <i wire:click="delete({{ $file->id }})" wire:loading.remove
                                                            wire:target="delete({{ $file->id }})"
                                                            class="flaticon-delete text-danger ml-1"></i>
                                                        <span wire:loading wire:target="delete({{ $file->id }})"
                                                            class="spinner spinner-track spinner-danger spinner-sm ml-1 mr-6"
                                                            role="status" aria-hidden="true"></span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($messageStatus)
            <div class="alert alert-success alert-styled-left alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
                {{ $messageStatus }}
            </div>
        @endif

        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Order Items
                    </h3>
                </div>
                <div class="card-toolbar">
                    @if (!$purchaseOrder->is_finalized)
                        <a href="{{ route('receiptEntries.receiptEntryAddItem', $purchaseOrder->id) }}"
                            class="btn btn-sm btn-primary mr-2">
                            <i class="flaticon-add icon-md" text-success mr-5"></i> Add Item
                        </a>
                        
                        {{-- Bulk Save Controls --}}
                        @if($purchaseOrder->receiptEntries()->where('is_saved', false)->exists())
                            <div class="btn-group mr-2" role="group">
                                <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                                    <i class="fas fa-check-square mr-1"></i> Select
                                </button>
                                <div class="dropdown-menu">
                                    <button wire:click="selectAllReceiptEntries" class="dropdown-item">
                                        <i class="fas fa-check-double mr-2"></i> All Unsaved ({{ $this->totalUnsavedCount }})
                                    </button>
                                    <button wire:click="selectCurrentPageReceiptEntries" class="dropdown-item">
                                        <i class="fas fa-check-square mr-2"></i> Current Page
                                    </button>
                                    <div class="dropdown-divider"></div>
                                    <button wire:click="deselectCurrentPageReceiptEntries" class="dropdown-item">
                                        <i class="fas fa-minus-square mr-2"></i> Deselect Current Page
                                    </button>
                                    <button wire:click="deselectAllReceiptEntries" class="dropdown-item">
                                        <i class="fas fa-square mr-2"></i> Deselect All
                                    </button>
                                </div>
                            </div>
                            
                            <button wire:click="confirmBulkSaveReceiptEntries" 
                                class="btn btn-sm btn-success mr-2"
                                @if(empty($selectedReceiptEntries)) disabled @endif>
                                <i class="fas fa-save mr-1"></i> 
                                Save Selected
                                @if($this->selectedCount > 0)
                                    ({{ $this->selectedCount }}/{{ $this->totalUnsavedCount }})
                                @endif
                            </button>
                        @endif
                        
                        <a wire:click="confirm" class="btn btn-sm btn-primary mr-2">
                            Finalize Receipt Entries
                        </a>
                    @else
                        <button class="btn btn-sm btn-secondary mr-2" disabled style="cursor: not-allowed">
                            Finalize Receipt Entries
                        </button>
                    @endif
                    <div wire:poll.10s="checkPendingDocumentHistory">
                        @if ($completedDocumentHistoryDocumentLink)
                            <a href="{{ $completedDocumentHistoryDocumentLink }}"
                                class="btn btn-sm btn-icon btn-success">
                                <i class="fas fa-download"></i>
                            </a>
                        @else
                            <button wire:click="checkIfCanGenerateExport" class="btn btn-sm btn-icon btn-success">
                                <i class="fa fa-file-export"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            <!--begin::Body-->
            <div class="card-body p-0">
                @if ($purchaseOrder->purchaseOrderItems()->exists())
                    <!--begin::Shopping Cart-->
                    <div class="table-responsive">
                        <table class="table">
                            <!--begin::Cart Header-->
                            <thead>
                                <tr>
                                    @if(!$purchaseOrder->is_finalized)
                                        <th class="text-center" style="width: 50px;">
                                            <label class="checkbox checkbox-square checkbox-primary">
                                                @php
                                                    $currentPageUnsavedIds = [];
                                                    foreach($receiptEntries as $entry) {
                                                        if(!$entry->is_saved) {
                                                            $currentPageUnsavedIds[] = $entry->id;
                                                        }
                                                    }
                                                    $currentPageSelectedCount = count(array_intersect($selectedReceiptEntries, $currentPageUnsavedIds));
                                                    $currentPageUnsavedCount = count($currentPageUnsavedIds);
                                                    $isCurrentPageFullySelected = $currentPageUnsavedCount > 0 && $currentPageSelectedCount == $currentPageUnsavedCount;
                                                    $isCurrentPagePartiallySelected = $currentPageSelectedCount > 0 && $currentPageSelectedCount < $currentPageUnsavedCount;
                                                @endphp
                                                <input type="checkbox" 
                                                    wire:click="selectCurrentPageReceiptEntries"
                                                    @if($isCurrentPageFullySelected) checked @endif
                                                    @if($isCurrentPagePartiallySelected) class="partial-check" @endif>
                                                <span></span>
                                            </label>
                                            @if($currentPageUnsavedCount > 0)
                                                <small class="text-muted d-block">{{ $currentPageSelectedCount }}/{{ $currentPageUnsavedCount }}</small>
                                            @endif
                                        </th>
                                    @endif
                                    <th class="text-center" style="width: 20%">
                                        Item</th>
                                    <th class="text-center">
                                        Unit Of Measurement
                                    </th>
                                    <th class="text-center">
                                        Ordered Quantity
                                    </th>
                                    <th class="text-center">
                                        Received Quantity
                                    </th>
                                    <th class="text-center" style="width: 16%;">
                                        Cost Per Unit
                                    </th>
                                    <th class="text-center">
                                        Total Cost
                                    </th>
                                    <th class="text-center">
                                        Received Quantity To Inventory
                                    </th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <!--end::Cart Header-->
                            <tbody>
                                @foreach ($receiptEntries as $receiptEntry)
                                    @livewire('receipt-entries.single-receipt-entry', ['receiptEntry' => $receiptEntry->id], key($purchaseOrder->id . '-single-receipt-entry-' . $receiptEntry->id))
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!--end::Shopping Cart-->

                    @if (method_exists($purchaseOrderItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseOrderItems->links() }}
                        </div>
                    @endif
                @endif
            </div>
            <!--end::Body-->
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('scroll', function() {
            localStorage.setItem('scrollPosition', window.scrollY);
        }, false);

        window.addEventListener('load', function() {
            if (localStorage.getItem('scrollPosition') !== null)
                window.scrollTo(0, localStorage.getItem('scrollPosition'));
        }, false);
    </script>
@endpush
