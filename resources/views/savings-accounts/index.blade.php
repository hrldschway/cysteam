@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Savings Accounts</h1>
    
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5>All Savings Accounts</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Account Number</th>
                            <th>User</th>
                            <th>Type</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Opening Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($savingsAccounts as $account)
                            <tr>
                                <td>{{ $account->id }}</td>
                                <td>{{ $account->account_number }}</td>
                                <td>{{ $account->user->name ?? 'N/A' }}</td>
                                <td>{{ $account->accountType->name ?? 'N/A' }}</td>
                                <td>{{ number_format($account->current_balance, 2) }}</td>
                                <td>
                                    <span class="badge {{ $account->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($account->status) }}
                                    </span>
                                </td>
                                <td>{{ $account->opening_date }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No savings accounts found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
