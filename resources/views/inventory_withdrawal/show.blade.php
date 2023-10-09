@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Inventory Withdrawal Details</span>
    </li>
@endsection

@section('content')
    <div class="w-100 d-flex justify-content-end mb-2">
        <div>
            <a href="{{ route('inventoryWithdrawals.inventoryWithdrawalPrint', $inventoryWithdrawal->id) }}" class="btn btn-sm btn-primary mr-2">
                <span class="navi-icon">
                    <i class="la la-print"></i>
                </span>
                <span class="navi-text">Print</span>
            </a>
        </div>

        @if (!$inventoryWithdrawal->is_submitted && $inventoryWithdrawal->inventoryWithdrawalItems->isNotEmpty())
            <a href="{{ route('inventoryWithdrawals.submit', $inventoryWithdrawal->id) }}" class="btn btn-sm btn-primary btn-submit-withdrawals">
                <i class="la la-send" text-success mr-5></i> Submit
            </a>
        @elseif ($inventoryWithdrawal->is_submitted && $inventoryWithdrawal->inventoryWithdrawalItems->isNotEmpty())
            <button class="btn btn-sm btn-secondary" disabled>Submitted</button>
        @endif
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory Withdrawal Details
                </h3>
            </div>
            
            <div class="card-toolbar">
                @if (!$inventoryWithdrawal->inventoryWithdrawalItems->count())
                    <form class="d-inline" action="{{ route('inventoryWithdrawals.destroy', $inventoryWithdrawal->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2"
                            type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Employee</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('employees.show', $inventoryWithdrawal->employee->id) }}">{{ $inventoryWithdrawal->employee->first_name . ' ' . $inventoryWithdrawal->employee->last_name }}</a> 
                                    </td>
                                </tr>

                                @if($inventoryWithdrawal->supplier)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Supplier</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('suppliers.show', $inventoryWithdrawal->supplier->id) }}">{{ $inventoryWithdrawal->supplier->name }}</a> 
                                        </td>
                                    </tr>
                                @endif

                                @if($inventoryWithdrawal->customer)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Customer</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('customers.show', $inventoryWithdrawal->customer->id) }}">{{ $inventoryWithdrawal->customer->name }}</a> 
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Description</span>
                                    </td>
                                    <td>
                                        {{ $inventoryWithdrawal->description }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Total Cost</span>
                                    </td>
                                    <td>
                                        @money($inventoryWithdrawal->total_amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Total Sales</span>
                                    </td>
                                    <td>
                                        @money($inventoryWithdrawal->total_sales ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Date</span>
                                    </td>
                                    @if($inventoryWithdrawal->date)
                                        <td>
                                            {{ Carbon\Carbon::parse($inventoryWithdrawal->date)->format('F j, Y') }}
                                        </td>
                                    @endIf
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @livewire('inventory-withdrawals.inventory-withdrawal-items.index', ['inventoryWithdrawalId' => $inventoryWithdrawal->id])

    @if ($inventoryWithdrawal->is_submitted && $inventoryWithdrawal->inventoryWithdrawalItems->isNotEmpty())
        <div class="d-flex justify-content-end mb-5">
            <a class="btn btn-primary" href="{{ route('inventoryWithdrawals.createInventory', $inventoryWithdrawal->id) }}">
                <i class="icon-xl la la-plus"></i> Create Inventory
            </a>
        </div>
        @include('inventory_withdrawal.inventories')
    @endif
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-withdrawals').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to edit and delete this after it's submitted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-submit-withdrawals').attr('href');
                    }
                });
            });
        });
    </script>
@endpush