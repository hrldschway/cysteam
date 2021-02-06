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
                                        <th>Total Receivable</th>
                                        <th>Total Collection</th>
                                        <th>Balance</th>
                                        <th>Last Date Updated</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <a href="{{ route('customers.show', $customer->id) }}">
                                                        {{ $customer->company }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money($customer->total_receivable ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money($customer->total_collection ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        @money($customer->total_receivable - $customer->total_collection ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        {{ date('F j, Y H:i:s A') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex align-items-center d-inline">
                                                <div class="ml-3">
                                                    <a href="{{ route('payments.create', $customer->id) }}" class="btn btn-sm btn-primary">
                                                        Payment
                                                    </a>

                                                    <a href="{{ route('payments.transaction', $customer->id) }}" class="btn btn-sm btn-primary">
                                                        Transactions
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif


                        @if(method_exists($customers, 'links'))
                            <div class="d-flex justify-content-center">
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
