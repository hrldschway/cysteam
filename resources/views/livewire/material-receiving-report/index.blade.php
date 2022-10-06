<div>
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex justify-content-end">
        @if ($pendingDocumentHistoryId && !$pendingDocumentHistoryFilePath)
            <div wire:poll="checkPendingDocumentHistory({{ $pendingDocumentHistoryId }})">
            </div>
        @endif

        @if ($pendingDocumentHistoryFilePath)
            <div class="alert alert-success cursor-pointer" role="alert">
                Your requested material receiving reports excel file is now ready!
                <a href="{{ $completedDocumentHistoryDocumentLink }}" class="alert-link">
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
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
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
                                            {{ $receiptEntryInventory->received_date }}
                                        </td>
                                        <td class="text-center">
                                            {{ $receiptEntryInventory->batch }}
                                        </td>
                                        <td class="text-center">
                                            {{ $receiptEntryInventory->purchase_order_id }}
                                        </td>
                                        <td class="text-center">
                                            {{ $receiptEntryInventory->purchase_request_id }}
                                        </td>
                                        <td class="text-center">
                                            MR ID
                                        </td>
                                        <td class="text-center">
                                            {{ object_get($receiptEntryInventory->supplier, 'name') }}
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
            </div>
        </div>
    </div>
    {{-- Material Receiving Reports --}}
</div>
