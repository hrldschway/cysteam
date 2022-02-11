<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Price History
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="table-responsive">
                    @if ($itemPurchasePriceHistories->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($itemPurchasePriceHistories as $itemPurchasePriceHistory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ date('F j, Y', strtotime($itemPurchasePriceHistory->created_at)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($itemPurchasePriceHistory->amount, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-muted">
                            No purchase price history.
                        </div>
                    @endif

                    @if (method_exists($itemPurchasePriceHistories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $itemPurchasePriceHistories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
