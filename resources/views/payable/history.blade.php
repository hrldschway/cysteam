@extends('layouts.admin')

@section('title', 'Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payables.transactions', $payable->id) }}" class="text-primary">Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payment History</a>
    </li>
@endsection

@section('content')
<h1>Payment History</h1>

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
                                    <span class="text-muted">Transaction</span>
                                </td>
                                <td>
                                    @switch($payableTransaction->source_type)
                                        @case("App\Models\PurchaseOrder")
                                            <a href="{{ route('purchaseOrders.show', $payableTransaction->source->id) }}">
                                                <span> Purchase Order </span><br>
                                                <span class="text-muted">
                                                    {{ $payableTransaction->source->payableTransaction->source->name }} ({{ $payableTransaction->source->payableTransaction->source->purchase_order_no }})
                                                </span>
                                            </a>
                                            @break
                                        @case("App\Models\Expense")
                                            <a href="{{ route('expenses.show', $payableTransaction->source->id) }}">
                                                <span> Expense </span><br>
                                                <span class="text-muted"> {{ $payableTransaction->source->particulars }} ({{ $payableTransaction->source->particulars }}) </span>
                                            </a>
                                            @break
                                        @case("App\Models\Liquidation")
                                            <a href="{{ route('pettyCashes.show', $payableTransaction->source->pettyCash->id) }}">
                                                <span> Petty Cash </span><br>
                                                <span class="text-muted">
                                                    {{ $payableTransaction->source->pettyCash->purpose }}
                                                </span>
                                            </a>
                                            @break
                                        @default
                                    @endswitch
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Original Amount</span>
                                </td>
                                <td>
                                    @money($payableTransaction->amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Latest Balance</span>
                                </td>
                                <td>
                                    @money($payableTransaction->balance ?? 0, 'PHP')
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
                Disbursement Transactions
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
                                <th>Amount</th>
                                <th>Payment At</th>
								<th>User</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($disbursements as $disbursement)
                                <tr>
                                    <td>-@money($disbursement->amount ?? 0, 'PHP')</td>
                                    <td>{{ $disbursement->created_at }}</td>
                                    <td>{{ $disbursement->source->user->name }}</td>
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
