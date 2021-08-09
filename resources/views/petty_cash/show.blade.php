@extends('layouts.admin')

@section('title', 'Show Petty Cash')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('pettyCashes.index') }}" class="text-primary">Petty Cash</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Petty Cash Details</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Petty Cash Details
            </h3>
        </div>

        @if ($pettyCash->disbursements->isEmpty())
            <div class="card-toolbar">
                <a href="{{ route('pettyCashes.edit', $pettyCash->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i>
                </a>

                <form class="d-inline" action="{{ route('pettyCashes.destroy', $pettyCash->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                        <i class="icon-xl la la-trash"></i>
                    </button>
                </form>
            </div>
        @endif
    </div>
    <div class="card-body">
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
                                    @if ($pettyCash->employee)
                                        <a href="{{ route('employees.show', $pettyCash->employee->id) }}">{{ $pettyCash->employee->first_name . ' ' . $pettyCash->employee->last_name }}</a>
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Description</span>
                                </td>
                                <td>
                                    {{ $pettyCash->description }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Budget Amount</span>
                                </td>
                                <td>
                                    @money($pettyCash->budget_amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Running Balance</span>
                                </td>
                                <td>
                                    @money($pettyCash->running_balance ?? 0, 'PHP')
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    @livewire('petty-cashes.show', ['pettyCashId' => $pettyCash->id])

@endsection
