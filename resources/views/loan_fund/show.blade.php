@extends('layouts.admin')

@section('title', 'Loan Fund Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('loanFunds.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Loan Fund Details</span>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Loan Fund Details
                </h3>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
                <div class="row">
                    <div class="col-sm-12">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Name</span>
                                    </td>
                                    <td>
                                        {{ $loanFund->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> User</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $loanFund->user_id) }}" target="_blank">
                                            {{ $loanFund->user->name }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Amount</span>
                                    </td>
                                    <td>
                                        @money($loanFund->total_amount, 'PHP')
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Available Amount</span>
                                    </td>
                                    <td>
                                        @money($loanFund->available_amount, 'PHP')
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @livewire('loan-funds.transactions.index', ['loanFundId' => $loanFund->id])
@endsection
