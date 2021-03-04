@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('lossesBrokerages.index') }}" class="text-muted">Losses and Brokerages</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Losses and Brokerages Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Losses and Brokerages Details
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Item</span>
                                </td>
                                <td>
                                    <a href="{{ route('items.show', $lossesBrokerage->item->id) }}">{{ $lossesBrokerage->item->name }}</a> 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Date</span>
                                </td>
                                <td>
                                    {{ $lossesBrokerage->date }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Quantity</span>
                                </td>
                                <td>
                                    {{ $lossesBrokerage->quantity }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Transaction Type</span>
                                </td>
                                <td>
                                    {{ $lossesBrokerage->transaction_type }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Reason</span>
                                </td>
                                <td>
                                    {{ $lossesBrokerage->reason }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Employee</span>
                                </td>
                                <td>
                                    {{ $lossesBrokerage->user->name }} 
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
@endsection
