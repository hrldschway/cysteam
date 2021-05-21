<div class="card card-custom mb-10">
    
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collections
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12">
            <div class="form-group">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($customers->isNotEmpty())
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Outstanding Balance</th>
                                        <th>Last Payment</th>
                                        <th>Last Payment At</th>
                                        <th>Credit Limit</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                            <a href="{{ route('customers.show', $customer->id) }}">
                                                @if (!$customer->company)
                                                    {{ $customer->personnel_name }}
                                                @else
                                                    {{ $customer->company }}
                                                @endif
                                            </a>
                                            {{-- <span class="text-muted">{{ $customer->extension_name}}</span> --}}
                                            @if(env('DISTRIBUTOR_POS'))
                                                <span class="text-muted">{{ $customer->extension_name}}</span>
                                            @else
                                                <span class="text-muted">{{ $customer->personnel_name}}</span>
                                            @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if ($customer->outstanding_balance > 0)
                                                @money($customer->outstanding_balance, 'PHP')
                                            @else
                                                Paid
                                            @endif
                                        </td>

                                        <td>
                                            @money($customer->last_payment_transaction['amount'] ?? 0, 'PHP')
                                        </td>

                                        <td title="{{ $customer->last_payment_transaction['created_at'] ?? "" }}">
                                            {{ isset($customer->last_payment_transaction['created_at']) ? Carbon\Carbon::parse($customer->last_payment_transaction['created_at'])->diffForHumans() : "" }}
                                        </td>

                                        <td>
                                            @money($customer->credit_limit ?? 0, 'PHP')
                                        </td>

                                        <td class="text-right">
                                            <a href="{{ route('collections.transaction', $customer->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif


                        @if(method_exists($customers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $customers->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
