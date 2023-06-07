@extends('layouts.admin')

@section('title', 'Employee Comission Details')

@section('breadcrumb-items')
    @if(!auth()->user()->hasExactRoles('Agent'))
        <li class="breadcrumb-item">
            <a href="{{ route('employeeCommissions.index') }}" class="text-muted">Overview</a>
        </li>
    @else
        <li class="breadcrumb-item">
            <a href="{{ route('salespersons.commissions', $employeeCommission->source_id) }}" class="text-muted">
                Overview
            </a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <span class="text-muted">Employee Comission Details</span>
    </li>
@endsection

@section('content')
<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Employee Comission Details
            </h3>
        </div>
    </div>
    <div class="card-body pt-0">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Name</span>
                            </td>
                            <td>
                                <div class="d-flex flex-col">
                                    @switch($employeeCommission->source_type)
                                        @case(App\Models\User::class)
                                                <a href="{{ route('users.show', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark text-hover-primary font-size-h6 font-weight-bold mr-3">
                                                    {{ $employeeCommission->name }}
                                                </a>
                                            @break
                                        @case(App\Models\Team::class)
                                                <a href="{{ route('teams.show', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark text-hover-primary font-size-h6 font-weight-bold mr-3">
                                                    {{ $employeeCommission->name }}
                                                </a>
                                            @break
                                        @case(App\Models\Salesperson::class)
                                                <a href="{{ route('salespersons.dashboard', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark text-hover-primary font-size-h6 font-weight-bold mr-3">
                                                    {{ $employeeCommission->name }}
                                                </a>
                                            @break
                                        @case(App\Models\Employee::class)
                                                <a href="{{ route('employees.show', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark text-hover-primary font-size-h6 font-weight-bold mr-3">
                                                    {{ $employeeCommission->name }}
                                                </a>
                                            @break
                                    @endswitch
                                    <span class="text-dark-50">
                                        {{ class_basename($employeeCommission->source_type) }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Commission Type</span>
                            </td>
                            <td>
                                {{ $employeeCommission->commission_type }}
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Description</span>
                            </td>
                            <td>
                                {{ $employeeCommission->description }}
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Percentage</span>
                            </td>
                            <td>
                                {{ floatval(number_format($employeeCommission->percentage, 2)) }}%
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Target Amount</span>
                            </td>
                            <td>
                                @money($employeeCommission->target_amount, 'PHP')
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Actual Amount</span>
                            </td>
                            <td>
                                @money($employeeCommission->actual_amount, 'PHP')
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Commission Amount</span>
                            </td>
                            <td>
                                @money($employeeCommission->commission_amount, 'PHP')
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Month</span>
                            </td>
                            <td>
                                {{ date('F, Y', strtotime($employeeCommission->month)) }} 
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Is locked</span>
                            </td>
                            <td>
                                @if($employeeCommission->is_locked)
                                    <i class="la la-check text-success"></i>
                                @else
                                    <i class="la la-close text-danger"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Is released</span>
                            </td>
                            <td>
                                @if($employeeCommission->is_released)
                                    <i class="la la-check text-success"></i>
                                @else
                                    <i class="la la-close text-danger"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Is closed</span>
                            </td>
                            <td>
                                @if($employeeCommission->is_closed)
                                    <i class="la la-check text-success"></i>
                                @else
                                    <i class="la la-close text-danger"></i>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 25%;">
                                <span class="text-muted"> Created by</span>
                            </td>
                            <td>
                                @php
                                    $user = App\Models\User::find($employeeCommission->created_by);
                                @endphp
                                {{ $user->name }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@livewire('comments.index', ['modelId' => $employeeCommission->id, 'modelType' => App\Models\EmployeeCommission::class])
@endsection
