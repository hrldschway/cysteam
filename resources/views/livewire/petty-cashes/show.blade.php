<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Disbursements
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($disbursements->isNotEmpty())
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th width="40%">Supplier</th>
                                <th>Transaction</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($disbursements as $disbursement)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="{{ route('suppliers.show', $disbursement->partner->id) }}">
                                                {{ $disbursement->partner->name }}
                                            </a>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            @switch($disbursement->payableTransaction->source_type)
                                                @case(App\Models\PurchaseOrder::class)
                                                    <a href="{{ route('purchaseOrders.show', $disbursement->payableTransaction->source->id) }}">
                                                        <span> Purchase Order </span>
                                                    </a>
                                                    @break
                                                @case(App\Models\Expense::class)
                                                    <a href="{{ route('expenses.show', $disbursement->payableTransaction->source->id) }}">
                                                        <span> Expenses </span>
                                                    </a>
                                                    @break
                                                @case(App\Models\BadOrder::class)
                                                    <a href="{{ route('cart.details', $disbursement->payableTransaction->source->cartItem->cart_id) }}">
                                                        <span> Bad Order </span>
                                                    </a>
                                                    @break
                                                @case(App\Models\Refund::class)
                                                    <a href="{{ route('cart.details', $disbursement->payableTransaction->source->cartItem->cart_id) }}">
                                                        <span> Refund </span>
                                                    </a>
                                                    @break
                                                @default
                                            @endswitch
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($disbursement->particulars)
                                                {{ $disbursement->particulars }}
                                            @else
                                                @switch($disbursement->payableTransaction->source_type)
                                                    @case(App\Models\BadOrder::class)
                                                        {{ $disbursement->payableTransaction->source->remarks }}
                                                        @break
                                                    @case(App\Models\Refund::class)
                                                        {{ $disbursement->payableTransaction->source->remarks }}
                                                        @break
                                                    @case(App\Models\Expense::class)
                                                        {{ $disbursement->payableTransaction->source->particulars }}
                                                        @break
                                                    @case(App\Models\PurchaseOrder::class)
                                                        {{ $disbursement->payableTransaction->source->name }} ({{ $disbursement->payableTransaction->source->purchase_order_no }})
                                                        @break
                                                    @default
                                                        {{ $disbursement->payableTransaction->source->particulars }}
                                                @endswitch
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            @money($disbursement->amount ?? 0, 'PHP')
                                        </div>
                                    </td>


                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('pettyCashes.detachDisbursement', [$pettyCash->id, $disbursement->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                            <span class="navi-text">Detach Disbursement</span>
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
                    <div class="d-flex justify-content-center">
                        {{ $disbursements->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
