<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Adjustment Request Items
            </h3>
        </div>
        <div class="card-toolbar">
            @if ($adjustmentRequest->is_done != 1)
                <a href="{{ route('adjustmentRequestItems.create', [$adjustment->id, $adjustmentRequest->id]) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus"></i> Add Item
                </a>
            @endif
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($adjustmentRequestItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Transaction Item</th>
                                    <th>Quantity</th>
                                    <th>Updated Price</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Adjustment Type</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($adjustmentRequestItems as $adjustmentRequestItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($adjustmentRequestItem->item->item->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('items.show', $adjustmentRequestItem->item->item->id) }}">
                                                            {{ $adjustmentRequestItem->item->item->name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ round($adjustmentRequestItem->quantity, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($adjustmentRequestItem->price ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($adjustmentRequestItem->amount_difference ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $adjustmentRequestItem->description }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($adjustmentRequestItem->adjustment_state == 'Adjustment Price')
                                                            Adjustment Price
                                                        @elseif ($adjustmentRequestItem->adjustment_state == 'Bad Order')
                                                            Bad Order
                                                        @else
                                                            No adjustment state selected!
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            {{-- <a href="{{ route('adjustmentRequestItems.show', [$adjustment->id, $adjustmentRequest->id, $adjustmentRequestItem->id]) }}" class="btn btn-sm btn-clean btn-icon" title="Adjust$adjustment->idment Request Item Details">
                                                <i class="la la-eye"></i>
                                            </a> --}}
                                            @if ($adjustmentRequest->is_done != 1)
                                                <form class="d-inline" action="{{ route('adjustmentRequestItems.destroy', [$adjustment->id, $adjustmentRequest->id, $adjustmentRequestItem->id]) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon"
                                                        type="submit">
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $adjustmentRequestItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>