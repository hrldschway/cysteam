@extends('layouts.admin')

@section('title', 'Disbursement Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('disbursements.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Disbursement Details</span>
    </li>
@endsection

@section('content')
<div>
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Disbursement Details
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Partner</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col line-height-md">
                                                    @if ($disbursement->partner_type == 'App\Models\Employee')
                                                        <a href="{{ route('employees.show', $disbursement->partner_id) }}">
                                                            <span class="line-height-sm d-block pb-2">
                                                                {{ $disbursement->partner->fullname  }}
                                                            </span>
                                                        </a>
                                                    @elseif ($disbursement->partner_type == 'App\Models\Supplier')
                                                        <a href="{{ route('suppliers.show', $disbursement->partner_id) }}">
                                                            <span class="line-height-sm d-block pb-2">
                                                                {{ $disbursement->partner->name  }}
                                                            </span>
                                                        </a>
                                                    @elseif ($disbursement->partner_type == 'App\Models\Customer')
                                                        <a href="{{ route('customers.show', $disbursement->partner_id) }}">
                                                            <span class="line-height-sm d-block pb-2">
                                                                {{ $disbursement->partner->company  }}
                                                            </span>
                                                        </a>
                                                    @endif
                                                    <span class="text-muted text-sm font-weight-bold">
                                                        {{ class_basename($disbursement->partner_type) }}
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Transaction Type</span>
                                            </td>
                                            <td>
                                                @if ($disbursement->payableTransaction->source_type == 'App\Models\Expense')
                                                    <a href="{{ route('expenses.show', $disbursement->payableTransaction->source_id) }}">
                                                        {{ $disbursement->payableTransaction->transaction_type }}
                                                    </a>
                                                @elseif ($disbursement->payableTransaction->source_type == 'App\Models\PurchaseOrder')
                                                    @php
                                                        $purchaseOrder = App\Models\PurchaseOrder::find($disbursement->payableTransaction->source_id);
                                                    @endphp
                                                    <a href="{{ route('purchaseOrders.show', $disbursement->payableTransaction->source_id) }}" class="d-flex flex-col">
                                                        <span class="text-primary">
                                                            {{ $disbursement->payableTransaction->transaction_type }}
                                                        </span>
                                                        <span class="text-dark-50">{{ $purchaseOrder->purchase_order_no }}</span>
                                                    </a>
                                                @elseif ($disbursement->payableTransaction->source_type == 'App\Models\Payslip')
                                                    <a href="{{ route('payslips.show', $disbursement->payableTransaction->source_id) }}">
                                                        {{ $disbursement->payableTransaction->transaction_type }}
                                                    </a>
                                                @else
                                                    {{ $disbursement->payableTransaction->transaction_type }}
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Particulars</span>
                                            </td>
                                            <td>
                                                @if($disbursement->particulars)
                                                    {{ $disbursement->particulars }}
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Mode Of Payment</span>
                                            </td>
                                            <td>
                                                @if($disbursement->mode_of_payment)
                                                    @if($disbursement->mode_of_payment == App\Enums\PaymentType::CHECK)
                                                        <div class="d-flex align-items-center flex-nowrap">
                                                            <span class="text-muted whitespace-no-wrap">Check #: </span>
                                                            <span class="text-dark-75 ml-2">{{ $disbursement->check_number ?? 'Check' }}</span>
                                                        </div>
                                                    @else  
                                                        <span class="text-left">
                                                            {{ $disbursement->mode_of_payment }}
                                                        </span> 
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($disbursement->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Disburse At</span>
                                            </td>
                                            <td>
                                                @if($disbursement->disburse_at)
                                                    {{ date('F j, Y', strtotime($disbursement->disburse_at)) }}
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Date Created</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($disbursement->created_at)) }}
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
            <!--end::Card-->
        </div>
    </div>
</div>
@endsection

