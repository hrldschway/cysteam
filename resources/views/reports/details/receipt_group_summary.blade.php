<div class="col-md-12 mb-5 no-printme">
    @foreach($carts as $cart)
        <a wire:click="receipt({{ $cart->id }})" class="btn btn-secondary btn-success m-2">
            #{{ $cart->reference_number }}
        </a>
    @endforeach
</div>

@if ($cartItems)
<div class="col-md-12 no-printme">
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Receipt Details
                </h3>
            </div>
            <a wire:click="closeReceipt()" class="btn btn-danger btn-success m-5">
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
                                    <th>DR/SI No.</th>
                                    <th>Item Name</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                            <h5>
                                Receipt No.: {{ $receiptNumber }}
                            </h5>
                                @foreach ($cartItems as $cartItem)
                                    <tr>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    @if ($cartItem->cart->dr_number)
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cartItem->cart->dr_number }} - (DR No.)
                                                        </span>
                                                    @elseif ($cartItem->cart->si_number)
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $cartItem->cart->si_number }} - (SI No.)
                                                        </span>
                                                    @else
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            No DR/SI No. attached
                                                        </span>
                                                    @endif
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
                                                    @foreach ($cartItem->inventories as $inventory)
                                                        @if (!empty($inventory->warehouse))
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $inventory->warehouse->name }}
                                                            </span>
                                                        @else
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            No warehouse
                                                        </span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    @foreach ($cartItem->inventories as $inventory)
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ round($inventory->pivot->quantity, 2) }}
                                                        </span>
                                                    @endforeach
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
</div>
@endif

<div class="col-md-12">
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Warehouse</th>
                                    <th class="text-center">Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td class="text-left">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $item->name }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-left">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if (!empty($item->warehouse))
                                                        {{ $item->warehouse }}
                                                    @else
                                                        No warehouse
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ round($item->quantity, 2) }}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-end py-8 px-8 py-md-10 px-md-0 no-printme">
    <div class="col-md-10">
        <div class="">
            <button type="button" class="btn btn-primary font-weight-bold float-right" onclick="window.print();"><i class="icon-xl la la-receipt"></i>
                Print
            </button>
        </div>
    </div>
</div>