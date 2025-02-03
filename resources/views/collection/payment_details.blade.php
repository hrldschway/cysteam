@extends('layouts.admin')

@section('title', 'Payment Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $collection->customer->id) }}" class="text-muted">
            Transaction
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Payment Details
        </span>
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
                            Payment Details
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
                                                <span class="text-muted">Customer</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('customers.show', $collection->customer->id) }}">
                                                    {{ $collection->customer->name }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Transaction</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col">
                                                    <span class="text-dark-75">
                                                        {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($collectionTransaction->source_type)) }}
                                                    </span>
                                                    <span class="font-weight-bolder text-muted">
                                                        #<span class="text-dark-75">
                                                            {{ $collectionTransaction->id }}
                                                        </span>
                                                    </span>
                                                    
                                                    <span class="text-muted">Payment to:
                                                        <span class="text-primary cursor-pointer"
                                                            title="Balance: @money($collectionTransaction->parent_collection_transaction_balance ?? 0, 'PHP')" data-toggle="tooltip">
                                                            {{ $collectionTransaction->parent_collection_transaction_id }}
                                                        </span>
                                                    </span>
                                                    @if ($collectionTransaction->is_bounced_check)
                                                        <span class="text-danger font-weight-bold">Bounced Check</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Collection Group</span>
                                            </td>
                                            <td>
                                                @if ($collectionTransaction->collectionGroup)
                                                    <span
                                                        class="label label-lg label-light-primary font-weight-bold label-inline whitespace-no-wrap">
                                                        {{ $collectionTransaction->collectionGroup->name }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($collectionTransaction->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Payment date</span>
                                            </td>
                                            <td>
                                                @if($collectionTransaction->payment_at)
                                                    {{ date('F j, Y', strtotime($collectionTransaction->payment_at)) }}
                                                @endif
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Remarks</span>
                                            </td>
                                            <td>
                                                {{ $collectionTransaction->remarks }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Date created</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($collectionTransaction->created_at)) }}
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Processed by</span>
                                            </td>
                                            <td>
                                                @php
                                                    $payment = App\Models\Payment::find($collectionTransaction->source_id);
                                                    $user = $payment->user
                                                @endphp
                                                <a href="{{ route('users.show', $user->id) }}" target="_blank">
                                                    {{ $user->name }}
                                                </a>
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