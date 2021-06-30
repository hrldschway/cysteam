@extends('layouts.admin')

@section('title', 'Show Adjustment')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $adjustment->partner->id) }}" class="text-primary">Customer</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjustment Details</a>
    </li>
@endsection

@section('content')
    {{-- <form class="d-inline" action="{{ route('adjustments.destroy', $adjustment->id) }}" method="post">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger font-weight-bolder btn-sm" type="submit">
            <i class="icon-xl la la-trash"></i>
        </button>
    </form> --}}

    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Adjustment Details
                        </h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 35%;">
                                                <span class="text-muted">
                                                    @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                        Customer
                                                    @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                        Supplier
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('customers.show', $adjustment->partner->id) }}">
                                                    @if ($adjustment->partner_type == 'App\Models\Customer')
                                                        {{ $adjustment->partner->company }} 
                                                        @if (!empty($adjustment->partner->personnel_name))
                                                            - ({{ $adjustment->partner->personnel_name }}) 
                                                        @elseif (!empty($adjustment->partner->extension_name))
                                                            - ({{ $adjustment->partner->extension_name }})
                                                        @endif
                                                    @elseif ($adjustment->partner_type == 'App\Models\Supplier')
                                                        {{ $adjustment->partner->name }}
                                                    @endif
                                                </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 35%;">
                                                <span class="text-muted">Transaction Type</span>
                                            </td>
                                            <td>
                                                @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                    Cart
                                                @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                    Purchase Order
                                                @endif
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 35%;">
                                                <span class="text-muted">Transaction</span>
                                            </td>
                                            <td>
                                                @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                    <a href="{{ route('reports.receiptDetail', $adjustment->transaction->id) }}">
                                                        {{ $adjustment->transaction->reference_number }}
                                                    </a>
                                                @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                    <a href="{{ route('purchaseOrders.show', $adjustment->transaction->id) }}">
                                                        {{ $adjustment->transaction->purchase_order_no }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 35%;">
                                                <span class="text-muted">
                                                    Original Total Amount
                                                </span>
                                            </td>
                                            <td>
                                                @if ($adjustment->partner_type == 'App\Models\Customer')
                                                    @money($adjustment->transaction->total_sales ?? 0, 'PHP')
                                                @elseif ($adjustment->partner_type == 'App\Models\Supplier')
                                                    @money($adjustment->transaction->total_amount ?? 0, 'PHP')
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 35%;">
                                                <span class="text-muted">
                                                    Latest Total Amount
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $latestAmount = $adjustment->transaction->total_sales;
                                                    foreach ($adjustment->adjustmentRequests as $adjustmentRequest) {
                                                        if ($adjustmentRequest->is_done == 1) {
                                                            if ($adjustment->partner_type == 'App\Models\Customer') {
                                                                if ($adjustmentRequest->document_type == 'Credit') {
                                                                    $latestAmount -= $adjustmentRequest->amount;
                                                                } elseif ($adjustmentRequest->document_type == 'Debit') {
                                                                    $latestAmount += $adjustmentRequest->amount;
                                                                }
                                                            }
                                                        }
                                                    }
                                                @endphp
                                                @money($latestAmount ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            @include('adjustment.adjustment_request')
        </div>
    </div>
@endsection

