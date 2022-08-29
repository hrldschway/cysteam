<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customer Transactions
                </h3>
            </div>
            <a class="btn btn-primary m-2 float-right" href="{{ route('customers.customerTransactionExport', ['customerId' => $customer->id]) }}">
                <i class="icon-xl la la-download"></i> Export
            </a>
        </div>
        <div class="card-body">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12  table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <tr>
                                    <th class="text-left">Receipt no.</th>
                                    <th class="text-left">SI/DR no.</th>
                                    <th class="text-left">Date</th>
                                    <th class="text-left">Employee</th>
                                    <th class="text-left">Total Sales</th>
                                    <th class="text-left">Payment Type</th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
        
                            <tbody>
                                @foreach ($carts as $cart)
                                <tr>
                                    <td>{{ $cart->reference_number }}</td>
                                    <td>
                                        @if ($cart->si_number)
                                            {{ $cart->si_number }}
                                        @elseif ($cart->dr_number)
                                            {{ $cart->dr_number }}
                                        @else
                                            No DR/SR No. attached
                                        @endif
                                    </td>
                                    <td>{{ Carbon\Carbon::parse($cart->created_at)->format('F j, Y') }}</td>
                                    <td><a href="{{ route('users.show', $cart->user->id) }}">{{ $cart->user->name }}</a></td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            @money($cart->total_sales ?? 0, 'PHP')

                                            @if ($cart->paymentAmountDetails->isNotEmpty())
                                                <button onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['cartId' => $cart->id]) }})"
                                                    wire:key="cart-{{ $cart->id }}-amount-details"
                                                    class="ml-1">
                                                    <i class="las la-external-link-square-alt text-primary icon-lg"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <td>{{ $cart->payment_type }}</td>
                                    <td>
                                        <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                    <td>
                                        @if ($cart->payment_type == 'Credit')
                                            @if ($cart->adjustment)
                                                <a href="{{ route('adjustments.show', [$cart->adjustment->id]) }}" class="btn btn-sm btn-primary" title="View Cart Adjustment">
                                                    Adjustment
                                                </a>
                                            @else
                                                <a href="{{ route('adjustments.create', [$customer->id, $cart->id]) }}" class="btn btn-sm btn-primary" title="Adjust Cart">
                                                    Adjustment
                                                </a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
        
                        </table>
                        <!--end: Datatable-->
                        @if(method_exists($carts, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $carts->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
