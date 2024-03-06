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

        <div class="card-body pt-5">
            <div class="col-md-12 d-flex px-0">
                <div class="col-md-4 pl-0 pr-2">
                    <div wire:ignore class="w-100">
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedPurchaseOrderId" name="state" id="purchase-order"
                                class="form-control searchable-select">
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
                                    PO <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 px-2">
                    <div wire:ignore class="w-100">
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedPurchaseRequestId" name="state" id="purchase-request"
                                class="form-control searchable-select">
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
                                    PR <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pl-2 pr-0">
                    <div wire:ignore class="w-100">
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedBatchNo" name="state" id="batch"
                                class="form-control searchable-select">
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

            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove class="col-md-12 px-0">
                @if ($receiptEntryInventories->isNotEmpty())
                    <table
                        class="table table-responsive table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th class="whitespace-no-wrap">
                                    MRR Date
                                </th>
                                <th class="whitespace-no-wrap">
                                    Batch No.
                                </th>
                                <th class="whitespace-no-wrap">
                                    PO ID
                                </th>
                                <th class="whitespace-no-wrap">
                                    PR ID
                                </th>
                                <th class="whitespace-no-wrap">
                                    MR ID
                                </th>
                                <th class="whitespace-no-wrap">
                                    Supplier
                                </th>
                                <th class="whitespace-no-wrap">
                                    Invoice No
                                </th>
                                <th class="whitespace-no-wrap">
                                    DR No
                                </th>
                                <th class="whitespace-no-wrap">
                                    Item Description
                                </th>
                                <th class="whitespace-no-wrap">
                                    Quantity
                                </th>
                                <th class="whitespace-no-wrap">
                                    UOM
                                </th>
                                <th class="whitespace-no-wrap">
                                    Unit Price
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($receiptEntryInventories as $receiptEntryInventory)
                                <tr>
                                    <td class="whitespace-no-wrap">
                                        @if ($receiptEntryInventory->received_at)
                                            {{ $receiptEntryInventory->received_at->format('F j, Y') }}
                                        @endif
                                    </td>
                                    <td>
                                        {{ $receiptEntryInventory->batch }}
                                    </td>
                                    <td>
                                        <a href="{{ route('purchaseOrders.show', $receiptEntryInventory->purchase_order_id) }}" target="_blank">
                                            {{ $receiptEntryInventory->purchase_order_id }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('purchaseRequests.show', $receiptEntryInventory->purchase_request_id) }}" target="_blank">
                                            {{ $receiptEntryInventory->purchase_request_id }}
                                        </a>
                                    </td>
                                    <td>
                                        MR ID
                                    </td>
                                    <td style="min-width: 200px">
                                        <a href="{{ route('suppliers.show', $receiptEntryInventory->supplier->id) }}" target="_blank">
                                            {{ object_get($receiptEntryInventory->supplier, 'name') }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="text-dark-75 text-truncate" style="max-width: 100px !important;" data-toggle="tooltip" data-title="{{ object_get($receiptEntryInventory->payable_transaction, 'invoice_number') }}">
                                            {{ object_get($receiptEntryInventory->payable_transaction, 'invoice_number') }}
                                        </div>
                                    </td>
                                    <td>
                                        
                                    </td>
                                    <td>
                                        <a href="{{ route('items.show', $receiptEntryInventory->item->id) }}" target="_blank">
                                            {{ object_get($receiptEntryInventory->item, 'name') }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $receiptEntryInventory->quantity }}
                                    </td>
                                    <td>
                                        {{ App\Enums\UnitOfMeasurement::PIECE }}
                                    </td>
                                    <td>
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
                @else
                    <div class="w-100 d-flex justify-content-center">
                        <div class="d-flex flex-col align-items-center">
                            <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                    <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                </g>
                            </svg><!--end::Svg Icon--></span>
                            <span class="text-lg text-dark mt-5">There are currently no receipt entry inventory.</span>
                        </div>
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
            renderPurchaseOrdersSelect();
            renderPurchaseRequestsSelect();
            renderBatchesSelect();

            function renderPurchaseOrdersSelect()
            {
                $('#purchase-order').select2({
                    placeholder: 'Select purchase order.',
                    width: '100%'
                });

                $('#purchase-order').on('change', function(e) {
                    @this.set('selectedPurchaseOrderId', e.target.value);
                });
            }

            function renderPurchaseRequestsSelect()
            {
                $('#purchase-request').select2({
                    placeholder: 'Select purchase request.',
                    width: '100%'
                });

                $('#purchase-request').on('change', function(e) {
                    @this.set('selectedPurchaseRequestId', e.target.value);
                });
            }

            function renderBatchesSelect()
            {
                $('#batch').select2({
                    placeholder: 'Select batch.',
                    width: '100%'
                });

                $('#batch').on('change', function(e) {
                    @this.set('selectedBatchNo', e.target.value);
                });
            }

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
