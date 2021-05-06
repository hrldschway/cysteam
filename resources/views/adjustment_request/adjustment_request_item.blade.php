<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Adjustment Request Items
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('adjustmentRequestItems.create', [$adjustment->id, $adjustmentRequest->id]) }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Add Adjustment Request
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        @if ($adjustmentRequestItems->isNotEmpty())
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" value="{{ request()->get('search') }}" placeholder="Search for..." />

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($adjustmentRequestItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Amount</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($adjustmentRequestItems as $adjustmentRequestItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($adjustmentRequestItem->item->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $adjustmentRequestItem->item->name }}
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
                                                        @money($adjustmentRequestItem->amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('adjustmentRequestItems.show', [$adjustment->id, $adjustmentRequest->id, $adjustmentRequestItem->id]) }}" class="btn btn-sm btn-clean btn-icon" title="Adjust$adjustment->idment Request Item Details">
                                                <i class="la la-eye"></i>
                                            </a>
                                            <form class="d-inline" action="{{ route('adjustmentRequestItems.destroy', [$adjustment->id, $adjustmentRequest->id, $adjustmentRequestItem->id]) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon"
                                                    type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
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