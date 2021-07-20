@extends('layouts.admin')

@section('title', 'Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Payables</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payables.transactions', $payable->id) }}" class="text-primary">Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Transaction Histories</a>
    </li>
@endsection

@section('content')
<h1>Transaction Histories</h1>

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
                                    <span class="text-muted"> Transaction</span>
                                </td>
                                <td>
                                    {{-- <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}" title="View Receipts">
                                        <span> Cart </span>
                                        <br>
                                        <span class="text-muted"> Ref No.: {{ $collectionTransaction->source->reference_number }} </span>
                                    </a> --}}
                                    @switch($payableTransaction->source_type)
                                        @case("App\Models\PurchaseOrder")
                                            <span> Purchase Order </span>
                                            @break
                                        @case("App\Models\AccountPayable")
                                            <span> Account Payable </span>
                                            @break
                                        @case("App\Models\ExpenseDistribution")
                                            <a href="{{ route('expenses.show', $payableTransaction->source->expense->id) }}">
                                                <span> Expense </span><br>
                                                <span class="text-muted"> {{ $payableTransaction->source->particulars }} ({{ $payableTransaction->source->expense->particulars }}) </span>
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
                Histories
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('disbursements.create') }}"  class="btn btn-sm btn-primary" title="Make Disbursement">
                <i class="la la-money-bill"></i> Make Disbursement
            </a>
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
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($histories as $history)
                                <tr>
                                    <td>-@money($history->amount ?? 0, 'PHP')</td>
                                    <td>{{ $history->created_at }}</td>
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
