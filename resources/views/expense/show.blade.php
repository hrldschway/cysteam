@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.index') }}" class="text-primary">Overview</a>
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
			@if (!$expense->is_submitted && $expense->amount > 0)
				<a href="{{ route('expenses.submit', $expense->id) }}" class="btn btn-primary btn-submit-expense">
					<i class="icon-xl la la-send" text-success mr-5></i> Submit
				</a>
			@elseif ($expense->is_submitted && $expense->amount > 0)
				<button class="btn btn-light" disabled>Submitted</button>
			@endif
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
                                    @if ($expense->employee)
                                        <a href="{{ route('employees.show', $expense->employee->id) }}">{{ $expense->employee->first_name . ' ' . $expense->employee->last_name }}</a>
                                    @endif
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

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Expense Date</span>
                                </td>
                                <td>
                                    {{ Carbon\Carbon::parse($expense->expense_at)->format('F j, Y') }}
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

                            @if ($expense->expenseDistributions->isNotEmpty() || $expense->is_paid)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Marked as Paid</span>
                                    </td>
                                    <td>
                                        @if($expense->is_paid)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        @else
                                            <div class="row justify-content-end mr-3">
                                                <a href="{{ route('expenses.markAsPaid', $expense->id) }}"
                                                    class="btn btn-sm btn-primary btn-mark-as-paid" data-toggle="tooltip"
                                                    data-title="Mark Expense as Paid">
                                                    Mark as Paid
                                                </a>
                                            </div>
                                        @endif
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


@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-submit-expense').on('click', function(e) {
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
                        location.href = $('.btn-submit-expense').attr('href');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function(e) {
            $('.btn-mark-as-paid').on('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Mark as Paid!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        location.href = $('.btn-mark-as-paid').attr('href');
                    }
                });
            });
        });
    </script>
@endpush
