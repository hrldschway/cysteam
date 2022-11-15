<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Quotation Items
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('purchaseQuotationItems.create', $purchaseQuotation->id) }}" class="btn btn-primary"
                target="_blank" data-toggle="tooltip" title="Add Purchase Quotation Item">
                <i class="icon-xl la la-plus"></i> Add Purchase Quotation Item
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control"
                        placeholder="Search for purchase quotation item" />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">
                            Search
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Description</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Unit</th>
                                <th class="text-center">Unit Price</th>
                                <th class="text-center">Amount</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($purchaseQuotationItems as $purchaseQuotationItem)
                                <tr class="po-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ $purchaseQuotationItem->item_id }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 d-block">
                                            <a href="{{ route('items.show', $purchaseQuotationItem->item_id) }}"
                                                class="d-block" target="_blank">
                                                {{ $purchaseQuotationItem->item->name }}
                                            </a>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 d-block">
                                            {{ number_format($purchaseQuotationItem->quantity, 2) }}
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 d-block">
                                            @if ($purchaseQuotationItem->size)
                                                {{ $purchaseQuotationItem->size->unit_of_measurement }}
                                            @else
                                                PIECE
                                            @endif
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 d-block">
                                            @money($purchaseQuotationItem->unit_price ?? 0, 'PHP')
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 d-block">
                                            @money($purchaseQuotationItem->amount ?? 0, 'PHP')
                                        </span>
                                    </td>

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#"
                                                class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('purchaseQuotationItems.edit', [$purchaseQuotation->id, $purchaseQuotationItem->id]) }}"
                                                            class="navi-link">
                                                            <span class="navi-icon">
                                                                <i class="la la-pencil"></i>
                                                            </span>
                                                            <span class="navi-text">
                                                                Edit Purchase Quotation Item
                                                            </span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="confirmDeletePurchaseQuotationItem({{ $purchaseQuotationItem->id }})"
                                                            title="Delete claim" class="navi-link cursor-pointer">
                                                            <span class="navi-icon mr-1">
                                                                <i class="la la-trash"></i>
                                                            </span>
                                                            <span class="navi-text">
                                                                Delete
                                                            </span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if (method_exists($purchaseQuotationItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseQuotationItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
