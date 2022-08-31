@extends('layouts.admin')

@section('title', 'Show Debt')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('debts.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Debt Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Debt Details
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Customer</span>
                                        </td>
                                        <td>
                                            {{ $debt->customer->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">SOA/DR Number</span>
                                        </td>
                                        <td>
                                            {{ $debt->receipt_number }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Amount Due</span>
                                        </td>
                                        <td>
                                            {{ $debt->amount_due }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Remarks</span>
                                        </td>
                                        <td>
                                            {{ $debt->remarks }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @livewire('debts.debt-items.debt-items', ['debtId' => $debt->id])
    </div>
</div>
@endsection