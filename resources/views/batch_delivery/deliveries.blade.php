<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Deliveries
            </h3>
        </div>
        <a wire:click="closeDelivery()" class="btn btn-danger btn-success m-5">
            Close
        </a>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Receipt</th>
                                <th>Item Name</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cartItems as $cartItem)
                                <tr>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $cartItem->cart->reference_number }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $cartItem->item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $cartItem->quantity }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if(method_exists($cartItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $cartItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>