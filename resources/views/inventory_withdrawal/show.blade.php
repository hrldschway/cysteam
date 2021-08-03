@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-primary">Inventory Withdrawals</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Inventory Withdrawal Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Withdrawal Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('inventoryWithdrawals.edit', $inventoryWithdrawal->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a>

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
            <!--end::Button-->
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
                                    <span class="text-muted">Employee</span>
                                </td>
                                <td>
                                    <a href="{{ route('employees.show', $inventoryWithdrawal->employee->id) }}">{{ $inventoryWithdrawal->employee->first_name . ' ' . $inventoryWithdrawal->employee->last_name }}</a> 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Description</span>
                                </td>
                                <td>
                                    {{ $inventoryWithdrawal->description }}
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

@livewire('inventory-withdrawals.inventory-withdrawal-item', ['inventoryWithdrawalId' => $inventoryWithdrawal->id])

@endsection
