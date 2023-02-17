@extends('layouts.admin')

@section('title', 'Show Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-primary">Overview</a>
    </li>

    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $customer->id) }}" class="text-primary">Customer Details</a>
    </li>

    <li class="breadcrumb-item">
        <a class="text-muted">Wallet Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Wallet Details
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
                                            <span class="text-muted"> Customer</span>
                                        </td>
                                        <td>
                                            {{ $customer->customer_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Wallet Balance</span>
                                        </td>
                                        <td>
                                            {{ $customer->wallet->balance }}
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
</div>

{{-- @livewire('customer.transaction', ['customerId' => $customer->id]) --}}
@livewire('customer.wallet.transaction', ['walletId' => $customer->wallet->id])

@endsection
