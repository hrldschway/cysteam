@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Collections</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Transactions</a>
    </li>
@endsection

@section('content')
<h1>Statement of Account</h1>
<div class="card-toolbar text-right font-weight-bolder m-2 offset-md-4 d-flex justify-content-end">
    <a href="{{ route('medias.show', ['customers', $collection->customer->id]) }}" class="btn btn-white font-weight-bolder no-printme m-1">
        View Documents
    </a>
</div>

<div class="card card-custom mb-10">
    
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer</span>
                                </td>
                                <td>
                                    <a href="{{ route('customers.show', $collection->customer->id) }}">
                                        @if (!$collection->customer->company)
                                            {{ $collection->customer->personnel_name }}
                                        @else
                                            {{ $collection->customer->company }}
                                        @endif
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Outstanding Balance</span>
                                </td>
                                <td>
                                    @money($collection->balance ?? 0, 'PHP')
                                </td>
                            </tr>
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title d-flex justify-content-between">
            <h3 class="card-label">
                Transactions
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('debts.create', ['from' => url()->current(), 'customerId' => $collection->customer->id]) }}" class="btn btn-sm btn-primary mr-3">
                <i class="icon-xl la la-plus"></i>Create Debt
            </a>
        </div> 
    </div>

    <div class="card-body">

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">

                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Transaction</th>
                                <th>Due Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($collectionTransactions as $collectionTransaction)
                                <tr>
                                    <td> {{ $collectionTransaction->created_at }} </td>
                                    <td> @money($collectionTransaction->amount ?? 0, 'PHP') </td>
                                    <td>
                                        @switch($collectionTransaction->source_type)
                                            @case("App\Models\Cart")
                                                <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}" title="View Receipts">
                                                    <span> Cart </span>
                                                    <br>
                                                    @if ($collectionTransaction->source->si_number)
                                                        <span class="text-muted"> SI No.: {{ $collection->collect->si_number }} </span>
                                                    @elseif ($collectionTransaction->source->dr_number)
                                                        <span class="text-muted"> DR No.: {{ $collection->collect->dr_number }} </span>
                                                    @else
                                                        <span class="text-muted"> Ref No.: {{ $collectionTransaction->source->reference_number }} </span>
                                                    @endif
                                                </a>
                                                @break
                                            @case("App\Models\Debt")
                                                <span>Debt</span>
                                                @break
                                            @default
                                        @endswitch
                                    </td>
                                    <td>
                                        {{ $collectionTransaction->due_date_at }}

                                        {{-- <a href="{{ route('cart.setDueDate', $collection->collect_id) }}" class="btn btn-sm btn-primary">
                                            Set Due Date
                                        </a> --}}
                                    </td>
                                    <td class="text-right">
                                        @if ($collectionTransaction->type !== 'payment')
                                            <a href="{{ route('collections.histories', [$collection->id, $collectionTransaction->id]) }}" class="btn btn-sm btn-primary" title="Histories">
                                                <i class="la la-history"></i> View Histories
                                            </a>
                                        @endif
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

@endsection
