@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.index') }}" class="text-primary">Expenses</a>
    </li>
    @if ($expense->trucking)
        <li class="breadcrumb-item">
            <a href="{{ route('truckings.show', $expense->trucking) }}" class="text-primary">Trucking Details</a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a class="text-muted">Expense Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Expense Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            {{-- <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a>  --}}

            <form class="d-inline" action="{{ route('expenses.destroy', $expense->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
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
                                    <span class="text-muted">User</span>
                                </td>
                                <td>
                                    <a href="{{ route('users.show', $expense->user->id) }}">{{ $expense->user->name }}</a> 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Employee</span>
                                </td>
                                <td>
                                    <a href="{{ route('employees.show', $expense->employee->id) }}">{{ $expense->employee->first_name . ' ' . $expense->employee->last_name }}</a> 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Type of Expense</span>
                                </td>
                                <td>
                                    {{ $expense->type_of_expense }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Supplier</span>
                                </td>
                                <td>
                                    @if ($expense->supplier)
                                        <a href="{{ route('suppliers.show', $expense->supplier->id) }}">
                                            {{ $expense->supplier->name }}
                                        </a>
                                    @elseif ($expense->payee)
                                        {{ $expense->payee }}
                                    @else
                                        No supplier attached!
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Reference</span>
                                </td>
                                <td>
                                    {{ $expense->reference }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Particulars</span>
                                </td>
                                <td>
                                    {{ $expense->particulars }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Amount</span>
                                </td>
                                <td>
                                    @money($expense->amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            @if ($expense->trucking_id)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Trucking</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('truckings.show', $expense->trucking->id) }}" class="btn-link">
                                            {{ $expense->trucking->name }} 
                                        </a>
                                    </td>
                                </tr>
                            @endif

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Documents: </span>
                                </td>
                                <td>
                                    <a href="{{ route('medias.show', ['expenses', $expense->id]) }}" class="btn-link"> View Supporting Documents </a>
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

@livewire('expenses.expense-distribution', ['expenseId' => $expense->id])

@endsection
