<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Purchase Quotation Details
                </h3>
            </div>
            <div class="card-toolbar">
                <a wire:click="$emit('openModal', 'purchase-quotations.form', {{ json_encode(['purchaseQuotationId' => $purchaseQuotation->id,]) }})"
                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update purchase quotation" data-toggle="tooltip">
                    <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                            <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                </a>
                <div class="dropdown dropdown-inline">
                    <a href="#" class="btn btn-sm btn-primary font-weight-bolder no-printme m-1 dropdown-toggle"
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
                                <a href="{{ route('purchaseQuotations.print', [$purchaseQuotation->id, 'isDisplayPrice' => true]) }}"
                                    class="navi-link cursor-pointer" target="_blank">
                                    <span class="navi-icon">
                                        <i class="la la-print"></i>
                                    </span>
                                    <span class="navi-text">
                                        Print Purchase Quotation (With Prices)
                                    </span>
                                </a>
                            </li>

                            <li class="navi-item">
                                <a href="{{ route('purchaseQuotations.print', [$purchaseQuotation->id, 'isDisplayPrice' => false]) }}"
                                    class="navi-link cursor-pointer" target="_blank">
                                    <span class="navi-icon">
                                        <i class="la la-print"></i>
                                    </span>
                                    <span class="navi-text">
                                        Print Purchase Quotation (Without Prices)
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                @isset($purchaseQuotation->supplier)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                Supplier
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('suppliers.show', $purchaseQuotation->supplier_id) }}">
                                                {{ $purchaseQuotation->supplier->name }}
                                            </a>
                                        </td>
                                    </tr>
                                @endisset

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Control Number
                                        </span>
                                    </td>
                                    <td>
                                        {{ $purchaseQuotation->control_number }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Item Count
                                        </span>
                                    </td>
                                    <td>
                                        {{ $purchaseQuotation->purchase_quotation_items_count }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Created Date
                                        </span>
                                    </td>
                                    <td>
                                        {{ $purchaseQuotation->created_at->format('F j, Y') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Purchase Quotation Items
                </h3>
            </div>
            <div class="card-toolbar">
                <button wire:click="$emit('openModal', 'purchase-quotations.purchase-quotation-items.form', {{ json_encode(['purchaseQuotationId' => $purchaseQuotation->id]) }})" class="btn btn-sm btn-primary">
                    <i class="flaticon-add icon-md"></i>
                    Create Purchase Quotation Item
                </button>
            </div>
        </div>

        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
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
                    <div wire:loading.remove class="col-md-12">
                        @if ($purchaseQuotationItems->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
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
                                                    <div class="symbol symbol-40 symbol-light-success mr-3">
                                                        <div class="symbol-label text-md">
                                                            {{ getNameInitials($purchaseQuotationItem->item->name) }}
                                                        </div>
                                                    </div>
                                                    <a href="{{ route('items.show', $purchaseQuotationItem->item_id) }}"
                                                        class="d-block" target="_blank">
                                                        {{ $purchaseQuotationItem->item->name }}
                                                    </a>
                                                </div>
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
                                                                <a wire:click="$emit('openModal', 'purchase-quotations.purchase-quotation-items.form', {{ json_encode(['purchaseQuotationId' => $purchaseQuotation->id, 'purchaseQuotationItemId' => $purchaseQuotationItem->id]) }})"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon">
                                                                        <i class="la la-pencil"></i>
                                                                    </span>
                                                                    <span class="navi-text">
                                                                        Edit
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
                            @if(method_exists($purchaseQuotationItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $purchaseQuotationItems->links() }}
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
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no purchase quotation items.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>