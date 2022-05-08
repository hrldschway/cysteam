<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Carts
            </h3>
        </div>
        {{-- <div class="card-toolbar">
            <!--begin::Button-->
            @if ($trucking->is_closed != 1)
                <a href="{{ route('pos.index', ['truckingId' => $trucking->id]) }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Add Cart
                </a>
            @endif
            <!--end::Button-->
        </div> --}}
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($carts->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-center">Reference No.</th>
                                    <th class="text-center">Total Cart Items</th>
                                    <th class="text-center">Total Sales</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($carts as $cart)
                                    <tr>
                                        <td class="text-center">
                                            <a href="{{ route('reports.receiptDetail', $cart->id) }}">
                                                {{ $cart->reference_number }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            {{ $cart->cartItems()->count() }}
                                        </td>
                                        <td class="text-center">
                                            @money($cart->total_sales ?? 0, 'PHP')
                                        </td>
                                        <td class="text-right">
                                            <div class="d-flex-inline">
                                                <a href="{{ route('truckings.cart', [$truckingId, $cart->id]) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-center">
                            {{ $carts->links() }}
                        </div>
                    @else
                        <div class="h2 text-center">
                            No cart attached.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
