<div>
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex justify-content-end">
        @if ($pendingDocumentHistoryId && !$pendingDocumentHistoryFilePath)
            <div wire:poll="checkPendingDocumentHistory({{ $pendingDocumentHistoryId }})">
            </div>
        @endif

        @if ($pendingDocumentHistoryFilePath)
            <div class="alert alert-success cursor-pointer" role="alert">
                Your requested material receiving reports excel file is now ready!
                <a href="{{ $completedDocumentHistoryDocumentLink }}" class="alert-link" target="_blank">
                    Download
                </a>
            </div>
        @endif

        <div class="dropdown dropdown-inline">
            <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Quick Actions
            </a>
            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                <ul class="navi navi-hover">
                    <li class="navi-header pb-1">
                        <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                            Select Action:
                        </span>
                    </li>

                    <li class="navi-item">
                        <a wire:click="checkIfCanGenerateMaterialReceivingReport" class="navi-link cursor-pointer"
                            target="_blank">
                            <span class="navi-icon">
                                <i class="la la-print"></i>
                            </span>
                            <span class="navi-text">
                                Generate Excel Document
                            </span>
                        </a>
                    </li>

                    <li class="navi-item">
                        <a href="{{ route('documentHistories.index', ['documentType' => Str::slug(App\Enums\DocumentHistoryTypeEnum::MATERIAL_RECEIVING_REPORT_SUMMARY)]) }}"
                            target="_blank" class="navi-link cursor-pointer">
                            <span class="navi-icon">
                                <i class="la la-file-excel"></i>
                            </span>
                            <span class="navi-text">
                                View Generated Material Receiving Reports
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Material Receiving Reports --}}
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Material Receiving Reports
                </h3>
            </div>

            <div class="card-toolbar">
                <div class="d-flex align-items-center justify-content-center flex-wrap">
                    <div class="input-group">
                        <div id="purchase-request-date-filter" class="input-group-prepend">
                            <input type="text" class="form-control" placeholder="Filter by date" readonly />
                        </div>
                        <div class="input-group-append">
                            @if ($startDate && $endDate)
                                <button id="reset-date-range" wire:click="resetDateRangeFilter()"
                                    class="btn btn-primary input-group-text">
                                    <i class="la la-calendar-times"></i>
                                </button>
                            @else
                                <span class="input-group-text">
                                    <i class="la la-calendar-check"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-between">
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedPurchaseOrderId" name="state" id="purchase-order"
                                class="form-control searchable-select" style="width: 72%">
                                <option value="All">
                                    All
                                </option>
                                @foreach ($purchaseOrderIds as $purchaseOrderId)
                                    <option value="{{ $purchaseOrderId }}">
                                        {{ $purchaseOrderId }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Purchase Orders <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedPurchaseRequestId" name="state" id="purchase-request"
                                class="form-control searchable-select" style="width: 65%">
                                <option value="All">
                                    All
                                </option>
                                @foreach ($purchaseRequestIds as $purchaseRequestId)
                                    <option value="{{ $purchaseRequestId }}">
                                        {{ $purchaseRequestId }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Purchase Requests <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-end mt-5">
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedBatchNo" name="state" id="batch"
                                class="form-control searchable-select" style="width: 72%">
                                <option value="All">
                                    All
                                </option>
                                @foreach ($batches as $batchNo)
                                    <option value="{{ $batchNo }}">
                                        {{ $batchNo }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Batches <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                @if ($receiptEntryInventories->isNotEmpty())
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="col-md-12 table-responsive">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-center">
                                            MRR Date
                                        </th>
                                        <th class="text-center">
                                            Batch No.
                                        </th>
                                        <th class="text-center">
                                            PO ID
                                        </th>
                                        <th class="text-center">
                                            PR ID
                                        </th>
                                        <th class="text-center">
                                            MR ID
                                        </th>
                                        <th class="text-center">
                                            Supplier
                                        </th>
                                        <th class="text-center">
                                            Invoice No
                                        </th>
                                        <th class="text-center">
                                            DR No
                                        </th>
                                        <th class="text-center">
                                            Item Description
                                        </th>
                                        <th class="text-center">
                                            Quantity
                                        </th>
                                        <th class="text-center">
                                            UOM
                                        </th>
                                        <th class="text-center">
                                            Unit Price
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($receiptEntryInventories as $receiptEntryInventory)
                                        <tr>
                                            <td class="text-center">
                                                @if ($receiptEntryInventory->received_at)
                                                    {{ $receiptEntryInventory->received_at->format('F j, Y') }}
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ $receiptEntryInventory->batch }}
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('purchaseOrders.show', $receiptEntryInventory->purchase_order_id) }}" target="_blank">
                                                    {{ $receiptEntryInventory->purchase_order_id }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('purchaseRequests.show', $receiptEntryInventory->purchase_request_id) }}" target="_blank">
                                                    {{ $receiptEntryInventory->purchase_request_id }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                MR ID
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('suppliers.show', $receiptEntryInventory->supplier->id) }}" target="_blank">
                                                    {{ object_get($receiptEntryInventory->supplier, 'name') }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                {{ object_get($receiptEntryInventory->payable_transaction, 'invoice_number') }}
                                            </td>
                                            <td class="text-center">
                                                DR No
                                            </td>
                                            <td class="text-center">
                                                {{ object_get($receiptEntryInventory->item, 'name') }}
                                            </td>
                                            <td class="text-center">
                                                {{ $receiptEntryInventory->quantity }}
                                            </td>
                                            <td class="text-center">
                                                {{ App\Enums\UnitOfMeasurement::PIECE }}
                                            </td>
                                            <td class="text-center">
                                                @money($receiptEntryInventory->purchase_price ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if (method_exists($receiptEntryInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $receiptEntryInventories->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="h1 mx-auto mt-10">
                        No Receipt Entry Inventory
                    </div>
                @endif
            </div>
        </div>
    </div>
    {{-- Material Receiving Reports --}}
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderPurchaseRequestDateFilter();

            $('#purchase-order').on('change', function(e) {
                @this.set('selectedPurchaseOrderId', e.target.value);
            });

            $('#purchase-request').on('change', function(e) {
                @this.set('selectedPurchaseRequestId', e.target.value);
            });

            $('#batch').on('change', function(e) {
                @this.set('selectedBatchNo', e.target.value);
            });

            window.addEventListener('reset-date-range', event => {
                $('#purchase-request-date-filter .form-control').val('');
            });
        });

        function renderPurchaseRequestDateFilter() {
            $('#purchase-request-date-filter').daterangepicker({
                buttonClasses: ' btn',
                applyClass: 'btn-primary',
                cancelClass: 'btn-secondary'
            }, function(start, end, label) {
                @this.set('startDate', start.format('YYYY-MM-DD'));
                @this.set('endDate', end.format('YYYY-MM-DD'));
                $('#purchase-request-date-filter .form-control')
                    .val(start.format('MMM DD, YYYY') + ' - ' + end.format('MMM DD, YYYY'));
            });
        }
    </script>
@endpush
