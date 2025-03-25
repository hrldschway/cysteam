@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column-fluid">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Account Statement Card -->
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
                        <!-- Financial Institution Info - Important for official statements -->
                        <div class="d-flex justify-content-between mb-8">
                            <div>
                                <h4 class="font-weight-bold">{{ config('app.name') }}</h4>
                                <p class="text-muted">Financial Services</p>
                                <p class="text-muted">Statement Period: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <h4 class="font-weight-bold text-primary">ACCOUNT STATEMENT</h4>
                                <p>Generated on: {{ now()->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        
                        <!-- Account Information -->
                        <div class="row mb-8">
                            <div class="col-lg-6">
                                <div class="card card-custom card-stretch gutter-b bg-white border">
                                    <div class="card-header bg-light-gray">
                                        <h5 class="card-title font-weight-bolder text-dark">Account Information</h5>
                                    </div>
                                    <div class="card-body pt-4">
                                        <div class="d-flex mb-3">
                                            <div class="flex-shrink-0 mr-4 mt-1">
                                                <i class="flaticon-user icon-2x text-dark-50"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                                    <div class="mr-3">
                                                        <div class="d-flex flex-wrap my-2">
                                                            <span class="text-muted font-weight-bold mr-lg-8 mr-5 mb-lg-0 mb-2">Account Holder:</span>
                                                            <span class="font-weight-bolder">{{ $account->owner_name }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- More account details -->
                                        <div class="d-flex mb-3">
                                            <div class="flex-shrink-0 mr-4 mt-1">
                                                <i class="flaticon-piggy-bank icon-2x text-dark-50"></i>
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
                                        
                                        <!-- Account holder details -->
                                        @php
                                            $customer = $account->customer ?? ($account->borrower->customer ?? null);
                                        @endphp
                                        
                                        <div class="separator separator-dashed my-6"></div>
                                        
                                        <div class="account-holder-info">
                                            <h6 class="font-weight-bold text-dark">Contact Information</h6>
                                            <p class="mb-1"><strong>Address:</strong> {{ $customer->street ?? 'N/A' }}</p>
                                            <p class="mb-1"><strong>Phone:</strong> {{ $customer->contact_number ?? 'N/A' }}</p>
                                            <p class="mb-1"><strong>Email:</strong> {{ $customer->email ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="card card-custom card-stretch gutter-b bg-white border">
                                    <div class="card-header bg-light-gray">
                                        <h5 class="card-title font-weight-bolder text-dark">Account Summary</h5>
                                    </div>
                                    <div class="card-body pt-4">
                                        <!-- Summary section - Important for financial statements -->
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-45 symbol-light mr-5">
                                                    <span class="symbol-label rounded-0">
                                                        <i class="flaticon-coins text-primary"></i>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark-75 font-weight-bold">Current Balance</span>
                                                    <span class="text-muted font-size-sm">As of {{ now()->format('M d, Y') }}</span>
                                                </div>
                                            </div>
                                            <span class="font-weight-bolder text-dark font-size-h2">@money($account->current_balance, 'PHP')</span>
                                        </div>
                                        
                                        <div class="separator separator-dashed my-6"></div>
                                        
                                        <!-- Account analytics -->
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="bg-gray-100 px-6 py-4 rounded-lg mb-5">
                                                    <span class="text-dark font-weight-bold d-block mb-1">Opening Balance</span>
                                                    <span class="font-weight-bolder text-dark-75">
                                                        @php
                                                            // For opening balance, we need the balance BEFORE the first transaction in our period
                                                            $openingBalance = ($transactions->first() ? $transactions->first()->previous_balance : $account->current_balance);
                                                            
                                                            // If we have no transactions but account exists, show current balance as opening balance
                                                            if ($transactions->isEmpty() && $account->current_balance > 0) {
                                                                $openingBalance = $account->current_balance;
                                                            }
                                                        @endphp
                                                        @money($openingBalance, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="bg-gray-100 px-6 py-4 rounded-lg mb-5">
                                                    <span class="text-dark font-weight-bold d-block mb-1">Closing Balance</span>
                                                    <span class="font-weight-bolder text-dark-75">
                                                        @php
                                                            // For closing balance, we show the balance AFTER the last transaction in our period
                                                            $closingBalance = ($transactions->last() ? $transactions->last()->new_balance : $account->current_balance);
                                                        @endphp
                                                        @money($closingBalance, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="bg-gray-100 px-6 py-4 rounded-lg">
                                                    <span class="text-success font-weight-bold d-block mb-1">Total Deposits</span>
                                                    <span class="font-weight-bolder text-dark-75">
                                                        @money($transactions->where('transaction_type', 'deposit')->sum('amount') + $transactions->where('transaction_type', 'interest')->sum('amount'), 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="bg-gray-100 px-6 py-4 rounded-lg">
                                                    <span class="text-danger font-weight-bold d-block mb-1">Total Withdrawals</span>
                                                    <span class="font-weight-bolder text-dark-75">
                                                        @money($transactions->where('transaction_type', 'withdrawal')->sum('amount'), 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Date Range Filter Form -->
                                        <form action="{{ route('savings-accounts.statement', $account->id) }}" method="GET" class="mt-8">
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
                                                <td class="text-right font-weight-bold">
                                                    @money($openingBalance, 'PHP')
                                                </td>
                                            </tr>
                                            
                                            @foreach($transactions as $transaction)
                                                <tr @if($transaction->description == 'Initial deposit') class="bg-light-success" @endif>
                                                    <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('M d, Y') }}</td>
                                                    <td>{{ $transaction->reference_number }}</td>
                                                    <td>{{ $transaction->description ?: ucfirst($transaction->transaction_type) }}</td>
                                                    <td class="text-right">
                                                        @if(in_array($transaction->transaction_type, ['deposit', 'interest']))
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
                                                <td class="text-right font-weight-bold">
                                                    @money($closingBalance, 'PHP')
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination for large transaction lists -->
                                @if(method_exists($transactions, 'links') && $transactions->hasPages())
                                    <div class="d-flex justify-content-center mt-5">
                                        {{ $transactions->appends(request()->except('page'))->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-custom alert-light-info fade show" role="alert">
                                    <div class="alert-icon"><i class="flaticon-info"></i></div>
                                    <div class="alert-text">
                                        No transactions found for the selected date range. 
                                        Account balance as of today: @money($account->current_balance, 'PHP')
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Disclaimer - Financial industry standard -->
                        <div class="mt-8 pt-5 border-top">
                            <p class="text-muted small">
                                <strong>Please Note:</strong> This statement is a summary of your account activity. 
                                If you find any discrepancies, please contact our customer service within 30 days. 
                                Interest rates are subject to change as per our terms and conditions.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Financial statement styling */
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
    /* Professional financial styling */
    .bg-light-gray {
        background-color: #f5f5f5 !important;
        border-bottom: 1px solid #ebedf3;
    }
    .table th {
        background-color: #f5f5f5 !important;
        font-weight: 600;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .border {
        border: 1px solid #ebedf3 !important;
    }
    /* Bank statement style highlighting */
    tr.bg-light-success {
        background-color: #f9f9f9 !important;
    }
    tr.bg-light-success:hover {
        background-color: #f5f5f5 !important;
    }
</style>
@endsection
