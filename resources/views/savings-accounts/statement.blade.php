@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!--begin::Card-->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label">
                                <span class="d-block text-dark font-weight-bolder">Savings Account Statement</span>
                                <span class="d-block text-muted mt-2 font-size-sm">Account #{{ $account->account_number }}</span>
                            </h3>
                        </div>
                        <div class="card-toolbar">
                            <a href="{{ route('savings-accounts.show', $account->id) }}" class="btn btn-light-primary font-weight-bold mr-2">
                                <i class="la la-arrow-left"></i> Back to Account
                            </a>
                            <button type="button" class="btn btn-primary font-weight-bold" onclick="window.print()">
                                <i class="la la-print"></i> Print Statement
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Account Information -->
                        <div class="row mb-8">
                            <div class="col-lg-6">
                                <div class="card card-custom card-stretch gutter-b bg-light-info">
                                    <div class="card-body pt-4">
                                        <div class="d-flex mb-3">
                                            <div class="flex-shrink-0 mr-4 mt-1">
                                                <i class="flaticon-user icon-2x text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                                    <div class="mr-3">
                                                        <div class="d-flex flex-wrap my-2">
                                                            <span class="text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">Account Holder:</span>
                                                            <span class="font-weight-bolder">{{ $account->borrower->name }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <div class="flex-shrink-0 mr-4 mt-1">
                                                <i class="flaticon-piggy-bank icon-2x text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                                    <div class="mr-3">
                                                        <div class="d-flex flex-wrap my-2">
                                                            <span class="text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">Account Type:</span>
                                                            <span class="font-weight-bolder">{{ $account->accountType->type_name }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <div class="flex-shrink-0 mr-4 mt-1">
                                                <i class="flaticon-calendar icon-2x text-muted"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                                    <div class="mr-3">
                                                        <div class="d-flex flex-wrap my-2">
                                                            <span class="text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">Opening Date:</span>
                                                            <span class="font-weight-bolder">{{ \Carbon\Carbon::parse($account->opening_date)->format('M d, Y') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="card card-custom card-stretch gutter-b bg-light-success">
                                    <div class="card-body pt-4">
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45 symbol-light-success mr-5">
                                                    <span class="symbol-label">
                                                        <i class="flaticon-coins text-success"></i>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark-75 font-weight-bold">Current Balance</span>
                                                    <span class="text-muted font-size-sm">As of {{ now()->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <span class="font-weight-bolder text-success font-size-h2">@money($account->current_balance, 'PHP')</span>
                                        </div>
                                        
                                        <!-- Date Range Filter Form -->
                                        <form action="{{ route('savings-accounts.statement', $account->id) }}" method="GET" class="mt-5">
                                            <div class="form-group row">
                                                <label class="col-form-label col-lg-3">Date Range:</label>
                                                <div class="col-lg-9 d-flex align-items-center">
                                                    <div class="input-group date mr-2">
                                                        <input type="date" class="form-control" name="start_date" value="{{ $startDate }}" />
                                                    </div>
                                                    <div class="input-daterange-to mx-2">to</div>
                                                    <div class="input-group date ml-2">
                                                        <input type="date" class="form-control" name="end_date" value="{{ $endDate }}" />
                                                    </div>
                                                    <button type="submit" class="btn btn-light-primary ml-3">Apply</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Transactions Table -->
                        <div class="mt-5">
                            <h4 class="font-weight-bold mb-6">Transaction History</h4>
                            
                            @if($transactions->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Date</th>
                                                <th>Reference</th>
                                                <th>Description</th>
                                                <th class="text-right">Deposit</th>
                                                <th class="text-right">Withdrawal</th>
                                                <th class="text-right">Previous Balance</th>
                                                <th class="text-right">New Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="bg-gray-100">
                                                <td colspan="5" class="font-weight-bold">Opening Balance</td>
                                                <td class="text-right font-weight-bold">-</td>
                                                <td class="text-right font-weight-bold">@money($transactions->first()->previous_balance ?? 0, 'PHP')</td>
                                            </tr>
                                            @foreach($transactions as $transaction)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('M d, Y') }}</td>
                                                    <td>{{ $transaction->reference_number }}</td>
                                                    <td>{{ $transaction->description ?: '-' }}</td>
                                                    <td class="text-right">
                                                        @if($transaction->transaction_type == 'deposit' || $transaction->transaction_type == 'interest')
                                                            <span class="text-success font-weight-bold">@money($transaction->amount, 'PHP')</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-right">
                                                        @if($transaction->transaction_type == 'withdrawal')
                                                            <span class="text-danger font-weight-bold">@money($transaction->amount, 'PHP')</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-right">@money($transaction->previous_balance, 'PHP')</td>
                                                    <td class="text-right font-weight-bold">@money($transaction->new_balance, 'PHP')</td>
                                                </tr>
                                            @endforeach
                                            <tr class="bg-gray-100">
                                                <td colspan="5" class="font-weight-bold">Closing Balance</td>
                                                <td class="text-right font-weight-bold">-</td>
                                                <td class="text-right font-weight-bold">@money($transactions->last()->new_balance ?? 0, 'PHP')</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-custom alert-light-info fade show" role="alert">
                                    <div class="alert-icon"><i class="flaticon-info"></i></div>
                                    <div class="alert-text">No transactions found for the selected date range.</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    @media print {
        .card-toolbar, .input-daterange-to, form button {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .table th, .table td {
            border: 1px solid #ddd !important;
        }
    }
    .input-daterange-to {
        display: flex;
        align-items: center;
        padding: 0 10px;
    }
</style>
@endsection
