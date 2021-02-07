@extends('layouts.admin')

@section('title', 'Collection')

@section('content')

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collections
            </h3>
        </div>
    </div>

    <div class="card-body">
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
                                        <th>Credit</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <a href="{{ route('customers.show', $customer->id) }}">
                                                {{ $customer->company }}
                                            </a>
                                        </td>
                                        <td>
                                            @money($customer->outstanding_balance ?? 0, 'PHP')
                                        </td>

                                        <td>
                                            @money($customer->last_payment_transaction['amount'] ?? 0, 'PHP')
                                        </td>

                                        <td>
                                            {{ $customer->last_payment_transaction['created_at'] ?? "" }}
                                        </td>

                                        <td>
                                            @money($customer->credit_limit ?? 0, 'PHP')
                                        </td>

                                        <td class="text-right">
                                            <a href="{{ route('payments.create', $customer->id) }}" class="btn btn-sm btn-primary">
                                                Payment
                                            </a>

                                            <a href="{{ route('collections.transaction', $customer->id) }}" class="btn btn-sm btn-primary">
                                                Transactions
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif


                        @if(method_exists($customers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{-- Todo: enable pagination --}}
                                {{-- {{ $customers->appends(['collections_page' => $collections->currentPage()])->links() }} --}}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
