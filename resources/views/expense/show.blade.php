@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.index') }}" class="text-primary">Expenses</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Expense Details</a>
    </li>
@endsection

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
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
                                    <span class="text-muted">Employee</span>
                                </td>
                                <td>
                                    <a href="{{ route('users.show', $expense->user->id) }}">{{ $expense->user->name }}</a> 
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
                                    <span class="text-muted">Expense Category</span>
                                </td>
                                <td>
                                    {{ $expense->expense_category }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Operating Expense</span>
                                </td>
                                <td>
                                    {{ $expense->operating_expense }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Vendor</span>
                                </td>
                                <td>
                                    @if ($expense->vendor)
                                        <a href="{{ route('vendors.show', $expense->vendor->id) }}">
                                            {{ $expense->vendor->name }}
                                        </a>
                                    @else
                                        No vendor attached!
                                    @endif
                                </td>
                            </tr>

                            {{-- <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Payee</span>
                                </td>
                                <td>
                                    {{ $expense->payee }} 
                                </td>
                            </tr> --}}

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Amount</span>
                                </td>
                                <td>
                                    {{ $expense->amount }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Tax Amount</span>
                                </td>
                                <td>
                                    {{ $expense->tax_amount }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Withholding Tax</span>
                                </td>
                                <td>
                                    {{ $expense->withholding_tax }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Tin Number</span>
                                </td>
                                <td>
                                    {{ $expense->tin_number }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Date Expense</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($expense->date_expense)->format('F j, Y') }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Is Recurring</span>
                                </td>
                                <td>
                                    @if ($expense->is_recurring == 1)
                                        Yes
                                    @else
                                        No
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Recurring Date</span>
                                </td>
                                <td>
                                    {{ $expense->recurring_date }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Recurring End Date</span>
                                </td>
                                <td>
                                    @if ($expense->recurring_end_at)
                                        {{ Carbon\Carbon::parse($expense->recurring_end_at)->format('F j, Y') }}
                                    @endif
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
@endsection
